<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Enums\Product\MediaTypeEnum;
use App\Models\Product\Product;
use App\Models\Product\ProductMedia;
use App\Models\User;
use Database\Factories\Product\ProductFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductMediaControllerTest extends TestCase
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

    public function test_show_returns_product_media_data()
    {
        $product = Product::factory()->withoutCallbacks()->create();
        $mediaPrimary = ProductMedia::factory()->create([
            'product_id' => $product->id,
            'is_primary' => true,
            'type' => MediaTypeEnum::IMAGE->value,
            'screen_size' => 'xl',
        ]);
        $mediaGallery = ProductMedia::factory()->create([
            'product_id' => $product->id,
            'is_primary' => false,
            'type' => MediaTypeEnum::IMAGE->value,
            'screen_size' => 'xl',
        ]);

        $route = route('admin-api.products.media.show', ['medium' => $product->id]);
        $response = $this->get($route);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                'primary',
                'gallery',
            ],
        ]);
        $response->assertJsonFragment([
            'id' => $mediaPrimary->id,
            'is_primary' => 1,
        ]);
        $response->assertJsonFragment([
            'id' => $mediaGallery->id,
            'is_primary' => 0,
        ]);
    }

    public function test_edit_returns_same_as_show()
    {
        $product = ProductFactory::new()->create();
        /* $mediaPrimary = ProductMedia::factory()->create([
            'product_id' => $product->id,
            'is_primary' => true,
            'type' => MediaTypeEnum::IMAGE->value,
            'screen_size' => 'xl',
        ]); */

        $showRoute = route('admin-api.products.media.show', ['medium' => $product->id]);
        $editRoute = route('admin-api.products.media.edit', ['medium' => $product->id]);

        $showResponse = $this->get($showRoute);
        $editResponse = $this->get($editRoute);

        $showResponse->assertStatus(200);
        $editResponse->assertStatus(200);
        $this->assertSame($showResponse->getContent(), $editResponse->getContent());
    }
}
