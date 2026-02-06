<?php

declare(strict_types=1);

namespace Database\Factories\Cart;

use App\Models\Cart\Cart;
use App\Models\User;
use App\Models\UserShippingAddress;
use Illuminate\Database\Eloquent\Factories\Factory;

class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition(): array
    {
        $user = User::factory()->create();
        $userShippingAddress = UserShippingAddress::factory()->create([
            'user_id' => $user->id,
        ]);

        return [
            'user_id' => $user->id,
            'user_shipping_address_id' => $userShippingAddress->id,
            'discount_code' => $this->faker->optional()->bothify('DISCOUNT-####'),
            'delivery_notes' => $this->faker->optional()->sentence(),
        ];
    }
}
