<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Behavior;
use App\Models\Rating;

class CsvDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path to the CSV files
        $dataDir = database_path('data');

        // Disable foreign key checks to optimize insertions and avoid constraint failures during seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::transaction(function () use ($dataDir) {
            $this->seedUsers($dataDir . '/users.xlsx - Sheet1.csv');
            $this->seedProducts($dataDir . '/products.xlsx - Sheet1.csv');
            $this->seedBehaviors($dataDir . '/behavior_15500.xlsx - Sheet1.csv');
            $this->seedRatings($dataDir . '/ratings.xlsx - Sheet1.csv');
        });

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function seedUsers($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Users...");
        
        $handle = fopen($filePath, "r");
        fgetcsv($handle); // Skip header [user_id, age, country]

        $users = [];
        $batchSize = 1000;

        while (($data = fgetcsv($handle)) !== false) {
            $users[] = [
                'id' => $data[0],
                'age' => $data[1],
                'country' => $data[2],
                'name' => 'User ' . $data[0], // Providing default values for required columns
                'email' => 'user' . $data[0] . '@example.com',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($users) >= $batchSize) {
                User::insertOrIgnore($users);
                $users = [];
            }
        }

        if (count($users) > 0) {
            User::insertOrIgnore($users);
        }

        fclose($handle);
    }

    private function seedProducts($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Products and Categories...");
        
        $handle = fopen($filePath, "r");
        fgetcsv($handle); // Skip header [product_id, category, price]

        $products = [];
        $categoriesMap = Category::pluck('id', 'name_en')->toArray(); // Assuming name_en or name field for category
        $categoriesMap = Category::pluck('id', 'name')->toArray();

        while (($data = fgetcsv($handle)) !== false) {
            $productId = $data[0];
            $categoryName = trim($data[1]);
            $price = $data[2];

            // Resolve Category ID
            if (!isset($categoriesMap[$categoryName]) && $categoryName !== '') {
                $category = Category::create([
                    'name' => $categoryName,
                    'name_ar' => 'تصنيف ' . $categoryName,
                ]);
                $categoriesMap[$categoryName] = $category->id;
            }

            $categoryId = $categoriesMap[$categoryName] ?? null;

            $products[] = [
                'id' => $productId,
                'category_id' => $categoryId,
                'price' => $price,
                'name' => 'Product ' . $productId,
                'name_ar' => 'منتج ' . $productId,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($products) >= $batchSize) {
                Product::insertOrIgnore($products);
                $products = [];
            }
        }

        if (count($products) > 0) {
            Product::insertOrIgnore($products);
        }

        fclose($handle);
    }

    private function seedBehaviors($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Behaviors...");
        
        $handle = fopen($filePath, "r");
        fgetcsv($handle); // Skip header [user_id, product_id, viewed, clicked, purchased]

        $behaviors = [];
        $batchSize = 1000;

        while (($data = fgetcsv($handle)) !== false) {
            $behaviors[] = [
                'user_id' => $data[0],
                'product_id' => $data[1],
                'viewed' => $data[2],
                'clicked' => $data[3],
                'purchased' => $data[4],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($behaviors) >= $batchSize) {
                Behavior::insert($behaviors);
                $behaviors = [];
            }
        }

        if (count($behaviors) > 0) {
            Behavior::insert($behaviors);
        }

        fclose($handle);
    }

    private function seedRatings($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Ratings...");
        
        $handle = fopen($filePath, "r");
        fgetcsv($handle); // Skip header [user_id, product_id, rating]

        $ratings = [];
        $batchSize = 1000;

        while (($data = fgetcsv($handle)) !== false) {
            $ratings[] = [
                'user_id' => $data[0],
                'product_id' => $data[1],
                'rating' => $data[2],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($ratings) >= $batchSize) {
                Rating::insert($ratings);
                $ratings = [];
            }
        }

        if (count($ratings) > 0) {
            Rating::insert($ratings);
        }

        fclose($handle);
    }
}
