<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Models\Product\Product;
use App\Models\Product\ProductSpecification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductSpecificationControllerTest extends TestCase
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

    public function test_show_returns_product_specifications()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $specifications = ProductSpecification::factory()->count(3)->create(['product_id' => $product->id]);

        $response = $this->getJson(route('admin-api.products.specifications.show', ['specification' => $product->id]));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'productSpecifications' => [
                        '*' => [
                            'id',
                            'product_id',
                            'specification_key',
                            'specification_value',
                            // add other fields as needed
                        ],
                    ],
                ],
            ]);
    }

    public function test_update_product_specifications()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $specifications = ProductSpecification::factory()->count(2)->create(['product_id' => $product->id]);

        $payload = [
            'product_id' => $product->id,
            'id' => [
                $specifications[0]->id,
                $specifications[1]->id,
            ],
            'specification_key' => [
                'Updated Name 1',
                'Updated Name 2',
            ],
            'specification_value' => [
                'Updated Value 1',
                'Updated Value 2',
            ],
        ];

        $response = $this->putJson(route('admin-api.products.specifications.update', ['specification' => $product->id]), $payload);

        $response->assertStatus(200)
            ->assertJsonFragment(['success' => true])
            ->assertJsonFragment(['message' => __('Updated successfully.')]);

        $this->assertDatabaseHas('product_specifications', [
            'product_id' => $product->id,
            'specification_key' => 'Updated Name 1',
            'specification_value' => 'Updated Value 1',
        ]);
        $this->assertDatabaseHas('product_specifications', [
            'product_id' => $product->id,
            'specification_key' => 'Updated Name 2',
            'specification_value' => 'Updated Value 2',
        ]);
    }

    public function test_edit_returns_same_as_show()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        ProductSpecification::factory()->count(2)->create(['product_id' => $product->id]);

        $showResponse = $this->getJson(route('admin-api.products.specifications.show', ['specification' => $product->id]));
        $editResponse = $this->getJson(route('admin-api.products.specifications.edit', ['specification' => $product->id]));

        $showResponse->assertStatus(200);
        $editResponse->assertStatus(200);
        $this->assertEquals($showResponse->json('data'), $editResponse->json('data'));
    }
}
