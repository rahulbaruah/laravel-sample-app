<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Models\Product\Product;
use App\Models\Product\ProductB2bPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductB2bPriceControllerTest extends TestCase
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

    public function test_show_returns_b2b_prices()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        ProductB2bPrice::factory()->count(2)->create(['product_id' => $product->id]);

        $response = $this->getJson(route('admin-api.products.b2bprices.show', $product->id));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'productB2bPrices' => [
                    ['id', 'product_id', 'min_qty_text', 'max_qty_text', 'bulk_rate_text', 'unit'],
                ],
            ],
        ]);
    }

    public function test_edit_returns_b2b_prices()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        ProductB2bPrice::factory()->create(['product_id' => $product->id]);

        $response = $this->getJson(route('admin-api.products.b2bprices.edit', $product->id));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'productB2bPrices' => [
                    ['id', 'product_id', 'min_qty_text', 'max_qty_text', 'bulk_rate_text', 'unit'],
                ],
            ],
        ]);
    }

    public function test_update_b2b_prices()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $b2bPrice = ProductB2bPrice::factory()->create(['product_id' => $product->id]);

        $payload = [
            'product_id' => $product->id,
            'id' => [$b2bPrice->id],
            'min_qty_text' => [5],
            'max_qty_text' => [10],
            'bulk_rate_text' => [99.99],
            'unit' => ['kg'],
        ];

        $response = $this->putJson(route('admin-api.products.b2bprices.update', $product->id), $payload);

        $response->assertOk();
        $response->assertJsonFragment(['success' => true]);
        $response->assertJsonFragment(['message' => __('Updated successfully.')]);
        $this->assertDatabaseHas('product_b2b_prices', [
            'id' => $b2bPrice->id,
            'product_id' => $product->id,
            'min_qty_text' => 5,
            'max_qty_text' => 10,
            'bulk_rate_text' => 99.99,
            'unit' => 'kg',
        ]);
    }
}
