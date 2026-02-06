<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\Product;

use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiProductRoutesTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $seed = true;

    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::factory()
                ->withoutCallbacks()
                ->has(Tag::factory()->count(3))
                ->has(ProductCategory::factory()->withoutCallbacks()->count(2))
                ->create();

        Storage::fake('s3');

        Mail::fake();
    }

    public function test_it_returns_product_details_for_valid_product(): void
    {
        $productId = $this->product->id;

        $slug = $this->product->slug;
        $response = $this->getJson(route('api-product.product.show', ['slug' => $slug, 'id' => $productId]));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'product' => [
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
                'available_in_cart',
                'available_in_wishlist',
            ],
        ]);
    }

    public function test_it_returns_b2b_details_for_valid_product(): void
    {
        $productId = $this->product->id;
        $response = $this->getJson(route('api-product.productb2b.details', ['id' => $productId]));
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'product_b2b_prices',
                'authenticated',
                'name',
                'email',
                'phone',
                'unit',
            ],
        ]);
    }

    public function test_it_submits_b2b_message_successfully(): void
    {
        $productId = $this->product->id;

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '1234567890',
            'quantity_req' => '100',
            'unit' => 'pieces',
            'delivery_address' => '123 Business St, Commerce City',
            'message' => 'Interested in bulk purchase',
        ];
        $response = $this->postJson(route('api-product.productb2b.message', ['id' => $productId]), $payload);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
        ]);

        Mail::assertQueued(\App\Mail\Api\ProductB2b\ProductB2bMessageSubmitted::class, function ($mail) {
            return $mail->queue === 'emails';
        });

        Mail::assertQueued(\App\Mail\Api\ProductB2b\ProductB2bMessageAcknowledgement::class, function ($mail) {
            return $mail->queue === 'emails';
        });
    }
}
