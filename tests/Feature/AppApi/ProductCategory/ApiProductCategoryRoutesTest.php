<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\ProductCategory;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiProductCategoryRoutesTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $seed = true;

    /**
     * @var \Illuminate\Database\Eloquent\Collection|\App\Models\ProductCategory\ProductCategory
     */
    protected \Illuminate\Database\Eloquent\Collection|\App\Models\ProductCategory\ProductCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Storage::fake('s3');
        $this->category = \App\Models\ProductCategory\ProductCategory::factory()->withoutCallbacks()->create();
    }

    public function test_it_returns_product_categories_index()
    {
        $response = $this->getJson(route('api-product-category.category.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'path',
                    'description',
                    'parent_id',
                    'images' => [
                        'main',
                    ],
                ],
            ],
        ]);
    }

    public function test_it_returns_product_category_show()
    {
        $response = $this->getJson(route('api-product-category.category.show', [
            'slug' => $this->category->slug,
            'id' => $this->category->id,
        ]));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                'product_category_details' => [
                    'id',
                    'name',
                    'path',
                    'description',
                    'parent_id',
                    'images' => [
                        'main',
                    ],
                ],
                'products' => [
                    'data' => [
                        '*' => [
                            'id',
                            'product_name',
                            'path',
                            'details',
                            'price',
                            'final_price',
                            'offer',
                            'is_similar_products_available',
                            'media' => [
                                'main',
                                'gallery',
                            ],
                        ],
                    ],
                    'pagination' => [
                        'current_page',
                        'first_page_url',
                        'prev_page_url',
                        'next_page_url',
                        'last_page_url',
                        'last_page',
                        'per_page',
                        'total',
                        'path',
                    ],
                ],
                'user_wishlist_items',
            ],
        ]);
    }
}
