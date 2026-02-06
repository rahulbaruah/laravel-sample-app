<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserShippingAddress>
 */
class UserShippingAddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('en_IN');

        return [
            'user_id' => User::factory(),
            'shipping_name' => $faker->name(),
            'shipping_address_line_1' => $faker->address(),
            'shipping_address_line_2' => $faker->streetAddress(),
            'shipping_phone' => $faker->phoneNumber(),
            'shipping_state' => $faker->state(),
            'shipping_city' => $faker->city(),
            'shipping_pin_code' => $faker->postcode(),
            'shipping_country' => $faker->country(),
            'billing_name' => $faker->name(),
            'billing_address_line_1' => $faker->address(),
            'billing_address_line_2' => $faker->address(),
            'billing_phone' => $faker->phoneNumber(),
            'billing_state' => $faker->state(),
            'billing_city' => $faker->city(),
            'billing_pin_code' => $faker->postcode(),
            'billing_country' => $faker->country(),
        ];
    }
}
