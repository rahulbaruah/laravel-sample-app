<?php

declare(strict_types=1);

namespace Database\Factories\Cart;

use App\Models\Cart\Cart;
use App\Models\Cart\CartItem;
use App\Models\Product\Product;
use App\Models\Product\ProductB2cPrice;
use App\Models\Product\ProductStock;
use App\Models\Shop\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition(): array
    {
        return [
            'cart_id' => Cart::factory(),
            'product_id' => Product::factory()->withoutCallbacks()
                            ->has(ProductStock::factory(), 'productStock')
                            ->has(ProductB2cPrice::factory(), 'productB2cPrice')
                            ->create(),
            'shop_id' => Shop::factory(),
            'quantity' => $this->faker->numberBetween(1, 10),
            'customer_notes' => $this->faker->optional()->sentence(),
        ];
    }
}
