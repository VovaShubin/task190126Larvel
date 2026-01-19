<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->get();

        if ($categories->isEmpty()) {
            $categories = Category::factory()->count(10)->create();
        }

        // Создаём товары с привязкой к уже существующим категориям
        for ($i = 0; $i < 200; $i++) {
            Product::factory()->create([
                'category_id' => $categories->random()->id,
            ]);
        }
    }
}

