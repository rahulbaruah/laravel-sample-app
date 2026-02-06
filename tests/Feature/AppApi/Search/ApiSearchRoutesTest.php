<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Search;

use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSearchRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        Product::factory()->count(50)->withoutCallbacks()->create([
            'product_name' => 'Test '.fake()->unique()->word(),
        ]);

        ProductCategory::factory()->count(20)->withoutCallbacks()->create([
            'name' => 'Cat '.fake()->unique()->word(),
        ]);
    }

    public function test_search_route_returns_successful_response()
    {
        $response = $this->getJson(route('api-search.search', ['q' => 'test']));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'products' => [
                    'data',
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

    public function test_autocomplete_route_returns_successful_response()
    {
        $response = $this->getJson(route('api-search.autocomplete', ['q' => 'tes']));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'product_name',
                    'path',
                    'media' => [
                        'main',
                    ],
                ],
            ],
        ]);
    }

    public function test_cat_autocomplete_route_returns_successful_response()
    {
        $response = $this->getJson(route('api-search.cat_autocomplete', ['q' => 'cat']));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                ],
            ],
        ]);
    }
}
