<?php

namespace Database\Seeders;

use App\CategoryState;
use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use App\Models\User;
use App\ProductState;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'test',
        ]);

        $category1 = Category::create([
            'state' => CategoryState::ACTIVE,
            'slug' => 'test-category',
            'title' => 'Test Category',
            'description' => 'Test Category Description',
        ]);
        $category2 = Category::create([
            'state' => CategoryState::ACTIVE,
            'slug' => 'discontinued',
            'title' => 'Discontinued',
            'description' => 'Discontinued',
        ]);

        foreach (range(1, 30) as $i) {
            $name = fake('fi-FI')->company();
            $product = Product::create([
                'state' => ProductState::ACTIVE,
                'sku' => sprintf("100-%02d0", $i),
                'slug' => Str::slug($name),
                'title' => $name,
                'description' => fake('fi-FI')->sentence(10),
                'price' => (rand(1111.1, 5555.5) * 5),
                'vat' => 25.5,
            ]);

            $product->categories()->attach($category1);
            if ($i % 2 == 0) {
                $product->categories()->attach($category2);
            }

            if ($i === 1) {
                $image = Image::upload(__DIR__ . '/../../tests/image.png');
                $product->images()->attach($image);
            }
        }

    }
}
