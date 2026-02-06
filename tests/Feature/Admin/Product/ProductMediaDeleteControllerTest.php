<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\Enums\Product\MediaTypeEnum;
use App\Models\Product\ProductMedia;
use App\Models\User;
use Database\Factories\Product\ProductFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductMediaDeleteControllerTest extends TestCase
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

    public function test_deletes_product_media_successfully()
    {
        $productMediaRepository = app(ProductMediaInterface::class);

        $product = ProductFactory::new()->create();

        $media = ProductMedia::where('product_id', $product->id)
                                ->where('type', MediaTypeEnum::IMAGE->value)
                                ->first();

        $prevProductMedias = $productMediaRepository->getAllMedia($media->id);

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->path));
        }

        $route = route('admin-api.products.media_delete', ['mediaId' => $media->id]);
        $response = $this->delete($route);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'message' => __('Product media deleted successfully.'),
        ]);

        $this->assertDatabaseMissing('product_media', [
            'id' => $media->id,
        ]);

        $screenSizes = config('settings.screenSizes_1');
        foreach ($screenSizes as $screenSize => $imgWidth) {
            $this->assertDatabaseMissing('product_media', [
                'product_id' => $product->id,
                'filename' => $media->filename,
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::IMAGE->value,
            ]);
        }

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->path));
        }
    }

    public function test_returns_error_if_media_not_found()
    {
        $nonExistentId = 999999;
        $route = route('admin-api.products.media_delete', ['mediaId' => $nonExistentId]);
        $response = $this->delete($route);

        $response->assertStatus(404);
    }
}
