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

class ProductVideoDeleteControllerTest extends TestCase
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

    public function test_deletes_product_video_successfully(): void
    {
        $productMediaRepository = app(ProductMediaInterface::class);

        $product = ProductFactory::new()->create();

        $media = ProductMedia::where('product_id', $product->id)
                            ->where('type', MediaTypeEnum::VIDEO->value)
                            ->first();

        $prevProductMedias = $productMediaRepository->getAllMedia($media->id);

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->path));
            Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->video_poster));
        }

        $route = route('admin-api.products.video_delete', ['mediaId' => $media->id]);
        $response = $this->delete($route);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'message' => __('Product media deleted successfully.'),
        ]);

        $this->assertDatabaseMissing('product_media', [
            'id' => $media->id,
        ]);

        $screenSizes = config('settings.screenSizes_video');

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $this->assertDatabaseMissing('product_media', [
                'product_id' => $product->id,
                'filename' => $media->filename,
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::VIDEO->value,
            ]);
        }

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->path));
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->video_poster));
        }
    }

    public function test_returns_error_if_video_media_not_found(): void
    {
        $nonExistentId = 999999;
        $route = route('admin-api.products.video_delete', ['mediaId' => $nonExistentId]);
        $response = $this->delete($route);

        $response->assertStatus(404);
    }
}
