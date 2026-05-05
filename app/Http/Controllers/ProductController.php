<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Behavior;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Run a Genetic Algorithm to learn optimal weights for recommendation scoring.
     */
    private function getBestWeights($user_id, $userPreferredCategory)
    {
        $populationSize = 10;
        $generations = 5;

        $population = [];

        // Initialize population with random weight distributions
        for ($i = 0; $i < $populationSize; $i++) {

            // Assign initial importance ranges based on domain assumptions:
            // purchases > clicks > category
            $w1 = mt_rand(1, 3);   // category (weak signal)
            $w2 = mt_rand(5, 10);  // clicks
            $w3 = mt_rand(8, 15);  // purchases (strongest signal)
            $w4 = mt_rand(5, 10);  // ratings

            $total = $w1 + $w2 + $w3 + $w4;

            // Normalize weights so that their sum equals 1
            // This ensures the model behaves as a weighted combination rather than
            // allowing any single feature to dominate due to scale differences
            $population[] = [
                'category_weight' => $w1 / $total,
                'behavior_weight' => $w2 / $total,
                'purchase_weight' => $w3 / $total,
                'rating_weight'   => $w4 / $total,
                'fitness' => 0
            ];
        }

        // Load user interaction data once for efficiency
        $behaviors = Behavior::where('user_id', $user_id)
            ->with('product')
            ->get();

        $userRatings = DB::table('ratings')
            ->where('user_id', $user_id)
            ->get()
            ->keyBy('product_id');

        /**
         * Fitness function:
         * Measures how well a given weight set reproduces the user's historical behavior.
         */
        $evaluateFitness = function ($chromosome) use ($behaviors, $userPreferredCategory, $userRatings) {

            if ($behaviors->isEmpty()) return 0;

            $totalError = 0;

            foreach ($behaviors as $behavior) {

                // Check whether product belongs to preferred category
                $categoryMatch = ($behavior->product &&
                    $behavior->product->category_id == $userPreferredCategory) ? 1 : 0;

                // Normalize interaction values into [0,1]
                // This prevents features with larger numeric ranges from dominating
                $clicked = min($behavior->clicked, 10) / 10;
                $purchased = min($behavior->purchased, 5) / 5;
                $rating = (isset($userRatings[$behavior->product_id])
                    ? $userRatings[$behavior->product_id]->rating : 0) / 5;

                // Target behavior score (ground truth)
                // Purchases are weighted highest because they indicate strong intent
                $targetImpact =
                    ($clicked * 0.3) +
                    ($purchased * 0.5) +
                    ($rating * 0.2);

                // Predicted score using current chromosome weights
                // Category influence is dampened to avoid overfitting to category alone
                $predictedImpact =
                    (($categoryMatch * 0.4) * $chromosome['category_weight']) +
                    ($clicked * $chromosome['behavior_weight']) +
                    ($purchased * $chromosome['purchase_weight']) +
                    ($rating * $chromosome['rating_weight']);

                // Accumulate absolute error
                $totalError += abs($predictedImpact - $targetImpact);
            }

            // Mean Absolute Error
            $mae = $totalError / count($behaviors);

            // Convert error into fitness
            // Lower error should yield higher fitness
            return 1 / (1 + $mae);
        };

        // Evolution loop
        for ($gen = 0; $gen < $generations; $gen++) {

            // Evaluate all chromosomes
            foreach ($population as &$chromosome) {
                $chromosome['fitness'] = $evaluateFitness($chromosome);
            }

            // Sort descending by fitness
            usort($population, fn($a, $b) => $b['fitness'] <=> $a['fitness']);

            // Select top 2 chromosomes
            $parent1 = $population[0];
            $parent2 = $population[1];

            // Crossover: randomly inherit each gene from one of the parents
            $child = [
                'category_weight' => (mt_rand(0,1) ? $parent1['category_weight'] : $parent2['category_weight']),
                'behavior_weight' => (mt_rand(0,1) ? $parent1['behavior_weight'] : $parent2['behavior_weight']),
                'purchase_weight' => (mt_rand(0,1) ? $parent1['purchase_weight'] : $parent2['purchase_weight']),
                'rating_weight'   => (mt_rand(0,1) ? $parent1['rating_weight'] : $parent2['rating_weight']),
            ];

            // Mutation: introduce small random changes
            // This helps prevent convergence to local optima
            foreach ($child as $key => $value) {
                if (mt_rand(1,100) <= 10) {
                    $child[$key] += (mt_rand(-1,1) * 0.1);
                }
            }

            // Ensure all weights remain positive
            foreach ($child as $key => $value) {
                $child[$key] = max(0.01, $value);
            }

            // Re-normalize to keep total weight = 1
            $sum = array_sum($child);
            foreach ($child as $key => $value) {
                $child[$key] = $value / $sum;
            }

            // Replace weakest chromosome
            array_pop($population);
            $population[] = $child;
        }

        // Return best solution
        return $population[0];
    }

    /**
     * Determine the user's preferred category based on interaction history.
     */
    private function getUserPreferredCategory($user_id)
    {
        // Combine all interaction types (views, clicks, purchases)
        // to capture overall user interest rather than relying on a single signal
        $category = Behavior::where('user_id', $user_id)
            ->join('products', 'behaviors.product_id', '=', 'products.id')
            ->select('products.category_id',
                DB::raw('SUM(clicked + purchased + viewed) as total'))
            ->groupBy('products.category_id')
            ->orderByDesc('total')
            ->first();

        return $category ? $category->category_id : null;
    }

    /**
     * Compute recommendation score for a product.
     */
    private function calculateScore($product, $weights, $userPreferredCategory, $behavior, $rating)
    {
        $categoryMatch = ($product->category_id == $userPreferredCategory) ? 1 : 0;

        // Small random value to avoid identical ranking for equal scores
        // This introduces slight diversity in results
        $jitter = mt_rand(0,100) / 1000;

        return
            ($categoryMatch * ($weights['category_weight'] * 0.6)) +
            ($behavior['clicked'] ?? 0) * $weights['behavior_weight'] +
            ($behavior['purchased'] ?? 0) * $weights['purchase_weight'] +
            ($rating ?? 0) * $weights['rating_weight'] +
            $jitter;
    }
}