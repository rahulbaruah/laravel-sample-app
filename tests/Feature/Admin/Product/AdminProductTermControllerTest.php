<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Models\Product\Product;
use App\Models\Product\ProductTerm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTermControllerTest extends TestCase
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

    public function test_show_returns_product_term_resource()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $productTerm = ProductTerm::factory()->create(['product_id' => $product->id]);

        $response = $this->getJson(route('admin-api.products.terms.show', $product->id));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'productTerm' => [
                    'id',
                    'product_id',
                    'shipping_return_terms',
                    'handling_care_instructions',
                ],
            ],
        ]);
    }

    public function test_edit_returns_product_term_resource()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $productTerm = ProductTerm::factory()->create(['product_id' => $product->id]);

        $response = $this->getJson(route('admin-api.products.terms.edit', $product->id));

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'productTerm' => [
                    'id',
                    'product_id',
                    'shipping_return_terms',
                    'handling_care_instructions',
                ],
            ],
        ]);
    }

    public function test_update_product_term()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $productTerm = ProductTerm::factory()->create(['product_id' => $product->id]);

        $payload = [
            'product_id' => $product->id,
            'shipping_return_terms' => 'Updated shipping terms',
            'handling_care_instructions' => 'Updated care instructions',
        ];

        $response = $this->putJson(route('admin-api.products.terms.update', $product->id), $payload);

        $response->assertOk();
        $response->assertJsonFragment(['success' => true]);
        $response->assertJsonFragment(['message' => __('Updated successfully.')]);

        $this->assertDatabaseHas('product_terms', [
            'product_id' => $product->id,
            'shipping_return_terms' => 'Updated shipping terms',
            'handling_care_instructions' => 'Updated care instructions',
        ]);
    }
}
