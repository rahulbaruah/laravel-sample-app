<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Models\Product\Product;
use App\Models\Product\ProductShippingCost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductShippingCostControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $adminUser = config('admin-users')[0]; //Super Admin User

        /** @var \Illuminate\Contracts\Auth\Authenticatable $admin */
        $admin = User::where('email', 'LIKE', $adminUser['email'])->first();
        if ($admin) {
            $this->actingAs($admin, 'sanctum');
        }
        Storage::fake('s3');
    }

    public function test_show_returns_product_shipping_cost()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $shippingCost = ProductShippingCost::factory()->create([
            'product_id' => $product->id,
        ]);

        $route = route('admin-api.products.shipping_costs.show', ['shipping_cost' => $product->id]);
        $response = $this->getJson($route);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'productShippingCost' => [
                        'id',
                        'product_id',
                        'is_available_for_export',
                        'shipping_cost_type',
                        'flat_shipping_cost_national',
                        'flat_shipping_cost_international',
                        'shipping_rate_national',
                        'shipping_rate_international',
                        'shipping_rate_unit',
                    ],
                ],
            ]);
    }

    public function test_edit_returns_product_shipping_cost()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $shippingCost = ProductShippingCost::factory()->create([
            'product_id' => $product->id,
        ]);

        $route = route('admin-api.products.shipping_costs.edit', ['shipping_cost' => $product->id]);
        $response = $this->getJson($route);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'productShippingCost' => [
                        'id',
                        'product_id',
                        'is_available_for_export',
                        'shipping_cost_type',
                        'flat_shipping_cost_national',
                        'flat_shipping_cost_international',
                        'shipping_rate_national',
                        'shipping_rate_international',
                        'shipping_rate_unit',
                    ],
                ],
            ]);
    }

    public function test_update_product_shipping_cost()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $shippingCost = ProductShippingCost::factory()->create([
            'product_id' => $product->id,
        ]);

        $payload = [
            'product_id' => $product->id,
            'is_available_for_export' => true,
            'shipping_cost_type' => 'flat', //flat, calculated
            'flat_shipping_cost_national' => 10.50,
            'flat_shipping_cost_international' => 25.75,
            'shipping_rate_national' => null,
            'shipping_rate_international' => null,
            'shipping_rate_unit' => null,
        ];

        $route = route('admin-api.products.shipping_costs.update', ['shipping_cost' => $product->id]);
        $response = $this->putJson($route, $payload);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'message',
            ]);
    }

    public function test_show_returns_empty_when_no_shipping_cost()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $route = route('admin-api.products.shipping_costs.show', ['shipping_cost' => $product->id]);
        $response = $this->getJson($route);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'productShippingCost' => [],
            ]);
    }
}
