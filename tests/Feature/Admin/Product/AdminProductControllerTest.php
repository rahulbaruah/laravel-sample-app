<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductControllerTest extends TestCase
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

    public function test_index_returns_products_and_categories_and_tags(): void
    {
        Product::factory()
                ->withoutCallbacks()
                ->has(Tag::factory()->count(3))
                ->has(ProductCategory::factory()->withoutCallbacks()->count(2))
                ->count(3)
                ->create();
        $response = $this->getJson(route('admin-api.products.products.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'products',
                'categories',
                'all_tags',
            ],
        ]);
    }

    public function test_create_returns_shops_categories_tags(): void
    {
        $response = $this->getJson(route('admin-api.products.products.create'));
        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'shops',
                'categories',
                'all_tags',
            ],
        ]);
    }

    public function test_store_creates_product(): void
    {
        $productData = Product::factory()->withoutCallbacks()->make()->toArray();
        $productCategories = ProductCategory::factory()->withoutCallbacks()->count(2)->create();
        $productData['tags'] = 'tags1,tags2,tags3';
        $productData['product_categories'] = $productCategories->pluck('id')->toArray();
        $response = $this->postJson(route('admin-api.products.products.store'), $productData);
        $response->assertOk();
        $response->assertJsonFragment(['message' => __('Product created successfully.')]);
        $this->assertDatabaseHas('products', [
            'product_name' => $productData['product_name'],
        ]);

        $product = Product::where('product_name', 'LIKE', $productData['product_name'])->first();
        $this->assertEquals(implode(',', $product->getTagNames()), $productData['tags']);
        $this->assertEquals($product->productCategories()->first()?->id, $productData['product_categories'][0]);
    }

    public function test_show_returns_product_details(): void
    {
        $product = Product::factory()
                ->withoutCallbacks()
                ->has(Tag::factory()->count(3))
                ->has(ProductCategory::factory()->withoutCallbacks()->count(2))
                ->create();
        $response = $this->getJson(route('admin-api.products.products.show', $product->id));
        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'product',
                'shops',
                'categories',
                'all_tags',
            ],
        ]);
    }

    public function test_edit_returns_product_details(): void
    {
        $product = Product::factory()
                ->withoutCallbacks()
                ->has(Tag::factory()->count(3))
                ->has(ProductCategory::factory()->withoutCallbacks()->count(2))
                ->create();
        $response = $this->getJson(route('admin-api.products.products.edit', $product->id));
        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'data' => [
                'product',
                'shops',
                'categories',
                'all_tags',
            ],
        ]);
    }

    public function test_update_modifies_product(): void
    {
        $product = Product::factory()
                ->withoutCallbacks()
                ->has(Tag::factory()->count(3))
                ->has(ProductCategory::factory()->withoutCallbacks()->count(2))
                ->create();
        $updateData = Product::factory()->withoutCallbacks()->make()->toArray();
        $updateData['tags'] = 'tagsupdated1,tagsupdated2,tagsupdated3';
        $updateData['product_categories'] = [1];
        $response = $this->putJson(route('admin-api.products.products.update', $product->id), $updateData);
        $response->assertOk();
        $response->assertJsonFragment(['message' => __('Product updated successfully.')]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'product_name' => $updateData['product_name'],
            'details' => $updateData['details'],
            'weight' => $updateData['weight'],
            'weight_unit' => $updateData['weight_unit'],
            'length' => $updateData['length'],
            'breadth' => $updateData['breadth'],
            'height' => $updateData['height'],
            'dimension_unit' => $updateData['dimension_unit'],
            'shop_id' => $updateData['shop_id'],
            'hsn' => $updateData['hsn'],
            'tax_percent' => $updateData['tax_percent'],
            'is_active' => $updateData['is_active'],
            'is_b2c_available' => $updateData['is_b2c_available'],
            'is_b2b_available' => $updateData['is_b2b_available'],
            'approved_by_user_id' => $updateData['approved_by_user_id'],
        ]);

        $this->assertEquals(implode(',', $product->getTagNames()), $updateData['tags']);
        $this->assertEquals($product->productCategories()->first()?->id, $updateData['product_categories'][0]);
    }

    public function test_destroy_deletes_product(): void
    {
        $product = Product::factory()
                ->withoutCallbacks()
                ->has(Tag::factory()->count(3))
                ->has(ProductCategory::factory()->withoutCallbacks()->count(2))
                ->create();
        $response = $this->deleteJson(route('admin-api.products.products.destroy', $product->id));
        $response->assertOk();
        $response->assertJsonFragment(['message' => __('Product deleted successfully.')]);
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
