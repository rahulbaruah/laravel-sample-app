<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Featured;

use App\Models\FeaturedList;
use App\Models\Product\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ApiFeaturedProductsTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $seed = true;

    public function test_returns_404_for_nonexistent_featured_list()
    {
        $response = $this->getJson(route('api-featured.view', ['id' => 999999]));
        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'status' => 'Error',
            ]);
    }

    public function test_returns_featured_products_for_valid_list()
    {
        $products = Product::factory()->count(5)->withoutCallbacks()->create();
        $featuredList = FeaturedList::factory()->create([
            'product_ids' => $products->pluck('id')->toArray(),
        ]);
        Cache::forget('featured_products:'.$featuredList->id);

        $response = $this->getJson(route('api-featured.view', ['id' => $featuredList->id]));
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'data' => [
                    'featured_title' => $featuredList->title,
                    'view_more_link' => $featuredList->view_more_link,
                ],
            ])
            ->assertJsonStructure([
                'data' => [
                    'products',
                    'user_wishlist_items',
                    'featured_title',
                    'view_more_link',
                ],
            ]);
    }
}
