<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\ProductCategory;

use App\Models\ProductCategory\ProductCategory;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCategoryControllerTest extends TestCase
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

    public function test_index_returns_product_categories_list()
    {
        ProductCategory::factory()
                    ->withoutCallbacks()
                    ->has(Tag::factory()->count(3))
                    ->count(2)
                    ->create();
        $response = $this->getJson(route('admin-api.product_categories.product_categories.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'description',
                    'parent_id',
                    'google_product_category_id',
                    'google_product_category_text',
                    'google_category',
                    'google_feeds_available',
                    'homepage_automation_flag',
                    'is_active',
                    'images' => [
                        'main',
                        'banner',
                        'menu',
                    ],
                    'tag_names',
                ],
            ],
        ]);
    }

    public function test_create_returns_product_categories_and_tags()
    {
        $response = $this->getJson(route('admin-api.product_categories.product_categories.create'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'product_categories',
                'all_tags',
            ],
        ]);
    }

    public function test_store_creates_product_category()
    {
        $payload = [
            'name' => 'Test Category',
            'description' => 'Test Description',
            'parent_id' => null,
            'google_product_category_id' => null,
            'google_feeds_available' => null,
            'google_product_category_text' => null,
            'homepage_automation_flag' => null,
            'tags' => 'tags1,tags2,tags3',
            'is_active' => true,
        ];
        $response = $this->postJson(route('admin-api.product_categories.product_categories.store'), $payload);
        $response->assertOk();
        $response->assertJsonFragment([
            'message' => 'Product Category created successfully.',
        ]);
        $this->assertDatabaseHas('product_categories', [
            'name' => 'Test Category',
            'description' => 'Test Description',
            'is_active' => true,
        ]);
    }

    public function test_show_returns_product_category_details()
    {
        $category = ProductCategory::factory()
                    ->withoutCallbacks()
                    ->has(Tag::factory()->count(3))
                    ->create();
        $response = $this->getJson(route('admin-api.product_categories.product_categories.show', $category->id));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'product_category',
                'product_categories',
                'all_tags',
            ],
        ]);
    }

    public function test_edit_returns_product_category_details()
    {
        $category = ProductCategory::factory()
                    ->withoutCallbacks()
                    ->has(Tag::factory()->count(3))
                    ->create();
        $response = $this->getJson(route('admin-api.product_categories.product_categories.edit', $category->id));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'product_category',
                'product_categories',
                'all_tags',
            ],
        ]);
    }

    public function test_update_modifies_product_category()
    {
        $category = ProductCategory::factory()
                    ->withoutCallbacks()
                    ->has(Tag::factory()->count(3))
                    ->create();
        $payload = [
            'name' => 'Updated Category',
            'description' => 'Updated Description',
            'tags' => 'tagsupdated1,tagsupdated2,tagsupdated3',
            'is_active' => false,
        ];
        $response = $this->putJson(route('admin-api.product_categories.product_categories.update', $category->id), $payload);
        $response->assertOk();
        $response->assertJsonFragment([
            'message' => 'Product Category updated successfully.',
        ]);
        $this->assertDatabaseHas('product_categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
            'description' => 'Updated Description',
            'is_active' => false,
        ]);
    }

    public function test_destroy_deletes_product_category()
    {
        $category = ProductCategory::factory()
                    ->withoutCallbacks()
                    ->has(Tag::factory()->count(3))
                    ->create();
        $response = $this->deleteJson(route('admin-api.product_categories.product_categories.destroy', $category->id));
        $response->assertOk();
        $response->assertJsonFragment([
            'message' => 'Product Category deleted successfully.',
        ]);
        $this->assertDatabaseMissing('product_categories', [
            'id' => $category->id,
        ]);
    }

    /* public function test_destroy_fails_for_id_1()
    {
        $category = ProductCategoryFactory::new()->create(['id' => 1]);
        $response = $this->deleteJson(route('admin-api.product_categories.product_categories.destroy', $category->id));
        $response->assertOk();
        $response->assertJsonFragment([
            'message' => 'Product Category cannot be deleted.',
        ]);
        $this->assertDatabaseHas('product_categories', [
            'id' => $category->id,
        ]);
    } */
}
