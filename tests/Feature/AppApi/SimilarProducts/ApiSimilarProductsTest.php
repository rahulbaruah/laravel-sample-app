<?php
declare(strict_types=1);

namespace Tests\Feature\AppApi\SimilarProducts;

use App\Models\SimilarProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiSimilarProductsTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $seed = true;

    public function test_similar_products_view_returns_404_for_invalid_id(): void
    {
        $response = $this->getJson(route('api-similar-products.view', ['id' => 999999]));
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'success',
            'message',
            'data',
        ]);
    }

    public function test_similar_products_view_returns_data_for_valid_id(): void
    {
        $similarProduct = SimilarProduct::factory()->create();

        $response = $this->getJson(route('api-similar-products.view', ['id' => $similarProduct->product_id]));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'primary_product',
                'primary_product_category',
                'primary_product_available_in_wishlist',
                'products',
                'user_wishlist_items',
            ],
        ]);
    }

    // TODO - Add proper wishlist item checks
    public function test_similar_products_view_wishlist_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $similarProduct = SimilarProduct::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->getJson(route('api-similar-products.view', ['id' => $similarProduct->product_id]));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'primary_product',
                'primary_product_category',
                'primary_product_available_in_wishlist',
                'products',
                'user_wishlist_items',
            ],
        ]);
    }
}
