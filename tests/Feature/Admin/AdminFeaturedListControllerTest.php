<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\FeaturedListPageTypeEnum;
use App\Models\FeaturedList;
use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFeaturedListControllerTest extends TestCase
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

    public function test_index_returns_featured_lists()
    {
        FeaturedList::factory()->count(3)->create();
        $response = $this->getJson(route('admin-api.featured_lists.featured_lists.index'));
        $response->assertOk();
        $response->assertJsonStructure(['data']);
    }

    public function test_store_creates_featured_list()
    {
        $data = FeaturedList::factory()->make()->toArray();
        $response = $this->postJson(route('admin-api.featured_lists.featured_lists.store'), $data);
        $response->assertOk();
        $this->assertDatabaseHas('featured_lists', [
            'title' => $data['title'],
            'product_ids' => json_encode($data['product_ids']),
            'view_more_link' => $data['view_more_link'],
            'page_type' => $data['page_type'],
            'page_type_id' => $data['page_type_id'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function test_show_returns_featured_list()
    {
        $featuredList = FeaturedList::factory()->create();
        $response = $this->getJson(route('admin-api.featured_lists.featured_lists.show', $featuredList->id));
        $response->assertOk();
        $response->assertJsonStructure(['data']);
    }

    public function test_update_modifies_featured_list()
    {
        $featuredList = FeaturedList::factory()->create();

        $products = Product::factory()->withoutCallbacks()->count(fake()->numberBetween(2, 3))->create();
        $productIds = $products->pluck('id')->toArray();

        //Set page type with id
        $page_type = fake()->randomElement(FeaturedListPageTypeEnum::cases())->value;
        if ($page_type === FeaturedListPageTypeEnum::CategoryPage->value) {
            //Create a product category and set its id
            $category = ProductCategory::factory()->withoutCallbacks()->create();
            $page_type_id = $category->id;
        } else {
            $page_type_id = null;
        }

        $update = [
            'title' => 'Updated Title',
            'product_ids' => $productIds,
            'view_more_link' => fake()->url(),
            'page_type' => $page_type,
            'page_type_id' => $page_type_id,
            'is_active' => fake()->boolean(),
        ];
        $response = $this->putJson(route('admin-api.featured_lists.featured_lists.update', $featuredList->id), $update);
        $response->assertOk();
        $this->assertDatabaseHas('featured_lists', [
            'id' => $featuredList->id,
            'title' => 'Updated Title',
            'product_ids' => json_encode($update['product_ids']),
            'view_more_link' => $update['view_more_link'],
            'page_type' => $update['page_type'],
            'page_type_id' => $update['page_type_id'],
            'is_active' => $update['is_active'],
        ]);
    }

    public function test_destroy_deletes_featured_list()
    {
        $featuredList = FeaturedList::factory()->create();
        $response = $this->deleteJson(route('admin-api.featured_lists.featured_lists.destroy', $featuredList->id));
        $response->assertOk();
        $this->assertDatabaseMissing('featured_lists', [
            'id' => $featuredList->id,
        ]);
    }
}
