<?php

namespace Database\Seeders;

use App\Models\Product\Product;
use App\Models\Product\ProductB2cPrice;
use App\Models\Product\ProductStock;
use App\Models\ProductCategory\ProductCategory;
use Illuminate\Database\Seeder;

class DummyProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Product::factory()->count(10)->create();

        Product::factory()
            ->count(10)
            ->has(ProductB2cPrice::factory(), 'productB2cPrice')
            ->has(ProductStock::factory(), 'productStock')
            ->create();

        foreach (Product::all() as $product) {
            $product_categories = ProductCategory::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $product->productCategories()->attach($product_categories);
        }
    }
}
