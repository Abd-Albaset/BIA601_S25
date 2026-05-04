<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Behavior;
use App\Models\Rating;
use Maatwebsite\Excel\Facades\Excel;

class ExcelDataSeeder extends Seeder
{
    public function run(): void
    {
        $dataDir = database_path('data');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->seedUsers($dataDir . '/users.xlsx');
        $this->seedProducts($dataDir . '/products.xlsx');
        $this->seedBehaviors($dataDir . '/behavior_15500.xlsx');
        $this->seedRatings($dataDir . '/ratings.xlsx');

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    private function seedUsers($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Users...");
        $data = Excel::toArray(new \stdClass(), $filePath)[0];
        array_shift($data); // Skip header

        $users = [];
        foreach ($data as $row) {
            if (!isset($row[0])) continue;
            $users[] = [
                'id' => $row[0],
                'age' => $row[1] ?? null,
                'country' => $row[2] ?? null,
                'name' => 'User ' . $row[0],
                'email' => 'user' . $row[0] . '@example.com',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($users, 1000) as $chunk) {
            User::insertOrIgnore($chunk);
        }
    }

    private function seedProducts($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Products...");
        $data = Excel::toArray(new \stdClass(), $filePath)[0];
        array_shift($data); // Skip header

        $products = [];
        $categoriesMap = Category::pluck('id', 'name')->toArray();

        foreach ($data as $row) {
            if (!isset($row[0])) continue;
            $productId = $row[0];
            $categoryName = isset($row[1]) ? trim($row[1]) : null;
            $price = $row[2] ?? 0;

            if ($categoryName && !isset($categoriesMap[$categoryName])) {
                $category = Category::create([
                    'name' => $categoryName,
                    'name_ar' => 'تصنيف ' . $categoryName,
                ]);
                $categoriesMap[$categoryName] = $category->id;
            }

            $products[] = [
                'id' => $productId,
                'category_id' => $categoryName ? $categoriesMap[$categoryName] : null,
                'price' => $price,
                'name' => 'Product ' . $productId,
                'name_ar' => 'منتج ' . $productId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($products, 1000) as $chunk) {
            Product::insertOrIgnore($chunk);
        }
    }

    private function seedBehaviors($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Behaviors...");
        $data = Excel::toArray(new \stdClass(), $filePath)[0];
        array_shift($data);

        $behaviors = [];
        foreach ($data as $row) {
            if (!isset($row[0])) continue;
            $behaviors[] = [
                'user_id' => $row[0],
                'product_id' => $row[1],
                'viewed' => $row[2] ?? 0,
                'clicked' => $row[3] ?? 0,
                'purchased' => $row[4] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($behaviors, 1000) as $chunk) {
            Behavior::insert($chunk);
        }
    }

    private function seedRatings($filePath)
    {
        if (!file_exists($filePath)) {
            $this->command->warn("File not found: $filePath");
            return;
        }

        $this->command->info("Seeding Ratings...");
        $data = Excel::toArray(new \stdClass(), $filePath)[0];
        array_shift($data);

        $ratings = [];
        foreach ($data as $row) {
            if (!isset($row[0])) continue;
            $ratings[] = [
                'user_id' => $row[0],
                'product_id' => $row[1],
                'rating' => $row[2] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($ratings, 1000) as $chunk) {
            Rating::insert($chunk);
        }
    }
}

