<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Models\Product\Product;
use App\Models\Product\ProductB2cOffer;
use App\Models\Product\ProductB2cPrice;
use App\Models\Product\ProductStock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductB2cPriceControllerTest extends TestCase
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

    public function test_show_returns_b2c_price_details(): void
    {
        $product = Product::factory()->withoutCallbacks()->create();
        ProductB2cPrice::factory()->create([
            'product_id' => $product->id,
        ]);
        ProductB2cOffer::factory()->create([
            'product_id' => $product->id,
        ]);
        ProductStock::factory()->create([
            'product_id' => $product->id,
        ]);

        $response = $this->getJson(route('admin-api.products.b2cprices.show', $product->id));
        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'productB2cPrice',
            ],
        ]);
        $response->assertJsonFragment([
            'product_id' => $product->id,
        ]);
    }

    public function test_edit_returns_b2c_price_details(): void
    {
        $product = Product::factory()->withoutCallbacks()->create();
        ProductB2cPrice::factory()->create([
            'product_id' => $product->id,
        ]);
        ProductB2cOffer::factory()->create([
            'product_id' => $product->id,
        ]);
        ProductStock::factory()->create([
            'product_id' => $product->id,
        ]);

        $response = $this->getJson(route('admin-api.products.b2cprices.edit', $product->id));
        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'productB2cPrice',
            ],
        ]);
        $response->assertJsonFragment([
            'product_id' => $product->id,
        ]);
    }

    public function test_update_modifies_b2c_price(): void
    {
        $product = Product::factory()->withoutCallbacks()->create();
        ProductB2cPrice::factory()->create([
            'product_id' => $product->id,
        ]);
        ProductB2cOffer::factory()->create([
            'product_id' => $product->id,
        ]);
        ProductStock::factory()->create([
            'product_id' => $product->id,
        ]);

        $updateData = [
            'product_id' => $product->id,
            'price' => 999,
            'quantity' => 50,
            'discount_type' => 'percentage_discount',
            'discount_percent' => 10,
            'offer_valid_from' => now()->toDateString(),
            'offer_valid_to' => now()->addDays(10)->toDateString(),
            'has_no_expiry' => false,
            'is_active' => true,
        ];

        $response = $this->putJson(route('admin-api.products.b2cprices.update', $product->id), $updateData);
        $response->assertOk();
        $response->assertJsonFragment(['message' => __('Updated successfully.')]);
        $this->assertDatabaseHas('product_b2c_prices', [
            'product_id' => $product->id,
            'price' => $updateData['price'],
        ]);

        $this->assertDatabaseHas('product_b2c_offers', [
            'product_id' => $product->id,
            'discount_type' => $updateData['discount_type'],
            'discount_percent' => $updateData['discount_percent'],
            'offer_valid_from' => $updateData['offer_valid_from'],
            'offer_valid_to' => $updateData['offer_valid_to'],
            'has_no_expiry' => false,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('product_stocks', [
            'product_id' => $product->id,
            'quantity' => $updateData['quantity'],
        ]);
    }
}
