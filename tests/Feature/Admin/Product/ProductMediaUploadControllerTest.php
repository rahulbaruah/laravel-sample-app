<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\Enums\Product\MediaTypeEnum;
use App\Models\Product\ProductMedia;
use App\Models\User;
use Database\Factories\Product\ProductFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductMediaUploadControllerTest extends TestCase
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

    public function test_uploads_product_image_and_creates_media()
    {
        $product = ProductFactory::new()->withoutCallbacks()->create();
        // $image = UploadedFile::fake()->image('product.jpg', 800, 800);

        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'product_image.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'product_id' => $product->id,
            'image' => $image,
            'alt' => 'Test Image Alt',
            'type' => MediaTypeEnum::IMAGE->value,
            'is_primary' => true,
            'is_active' => true,
            'position' => 1,
            'image_exist' => false,
        ];

        $route = route('admin-api.products.media_upload');
        $response = $this->post($route, $payload);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'data' => [
                'id',
                'filename',
                'path',
                'alt',
                'width',
                'height',
                'mime_type',
                'screen_size',
                'video_poster',
                'video_poster_width',
                'video_poster_height',
            ],
        ]);

        // $this->assertDatabaseHas('product_media', [
        //     'id' => $response->json('data.id'),
        //     'product_id' => $product->id,
        //     'filename' => $response->json('data.filename'),
        //     'path' => removeDomainFromUrl($response->json('data.path')),
        //     'alt' => 'Test Alt',
        //     'width' => $response->json('data.width'),
        //     'height' => $response->json('data.height'),
        //     'mime_type' => $response->json('data.mime_type'),
        //     'screen_size' => $response->json('data.screen_size'),
        //     'type' => MediaTypeEnum::IMAGE->value,
        //     'is_primary' => true,
        //     'is_active' => true,
        // ]);

        $productMediaRepository = app(ProductMediaInterface::class);

        // $media = $productMediaRepository->findByAlt('Test Image Alt');

        $media = $productMediaRepository->find($response->json('data.id'));

        $screenSizes = config('settings.screenSizes_1');

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $actualMedia = $productMediaRepository->findByScreenSizeAndFilename(
                $product->id,
                $screenSize,
                $media->filename
            );

            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $actualMedia->filename,
                'alt' => 'Test Image Alt',
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::IMAGE->value,
                'is_active' => true,
                'is_primary' => true,
            ]);

            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->path));
        }
    }

    public function test_uploads_product_image_and_updates_media()
    {
        $productMediaRepository = app(ProductMediaInterface::class);

        $product = ProductFactory::new()->create();
        // $image = UploadedFile::fake()->image('product.jpg', 800, 800);

        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::IMAGE->value)
                        ->first();

        $prevProductMedias = $productMediaRepository->getAllMedia($media->id);

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->path));
        }

        $imagePath = storage_path('app/test_image.jpg');
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'product_image.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'product_id' => $product->id,
            'image' => $image,
            'alt' => 'Test Alt Updated',
            'type' => MediaTypeEnum::IMAGE->value,
            'is_primary' => true,
            'is_active' => true,
            'position' => 1,
            'image_exist' => false,
        ];

        $route = route('admin-api.products.media_upload', $media->id);
        $response = $this->post($route, $payload);

        $response->assertSuccessful();
        $response->assertJsonStructure([
            'data' => [
                'id',
                'filename',
                'path',
                'alt',
                'width',
                'height',
                'mime_type',
                'screen_size',
                'video_poster',
                'video_poster_width',
                'video_poster_height',
            ],
        ]);

        // $this->assertDatabaseHas('product_media', [
        //     'id' => $response->json('data.id'),
        //     'product_id' => $product->id,
        //     'filename' => $response->json('data.filename'),
        //     'path' => removeDomainFromUrl($response->json('data.path')),
        //     'alt' => 'Test Alt Updated',
        //     'width' => $response->json('data.width'),
        //     'height' => $response->json('data.height'),
        //     'mime_type' => $response->json('data.mime_type'),
        //     'screen_size' => $response->json('data.screen_size'),
        //     'type' => MediaTypeEnum::IMAGE->value,
        //     'is_primary' => true,
        //     'is_active' => true,
        // ]);

        $newMedia = $productMediaRepository->find($media->id);

        $screenSizes = config('settings.screenSizes_1');

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $actualMedia = $productMediaRepository->findByScreenSizeAndFilename(
                $product->id,
                $screenSize,
                $newMedia->filename
            );

            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $actualMedia->filename,
                'alt' => 'Test Alt Updated',
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::IMAGE->value,
                'is_active' => true,
                'is_primary' => true,
            ]);

            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->path));
        }

        // $productMedias = $productMediaRepository->getAllMedia($response->json('data.id'));

        // foreach ($productMedias as $productMedia) {
        //     Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->path));
        // }

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->path));
        }
    }

    public function test_updates_media_alt_without_image()
    {
        $product = ProductFactory::new()->create();
        // $media = ProductMedia::factory()->create([
        //     'product_id' => $product->id,
        //     'alt' => 'Old Alt',
        //     'type' => MediaTypeEnum::IMAGE->value,
        //     'is_primary' => true,
        //     'is_active' => true,
        //     'screen_size' => 'xl',
        // ]);

        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::IMAGE->value)
                        ->first();

        $payload = [
            'product_id' => $product->id,
            'alt' => 'Updated Alt',
            'type' => MediaTypeEnum::IMAGE->value,
            'is_primary' => true,
            'is_active' => true,
            'image_exist' => true,
        ];

        $route = route('admin-api.products.media_upload', ['mediaId' => $media->id]);
        $response = $this->post($route, $payload);

        $response->assertStatus(200);
        $response->assertJsonFragment(['alt' => 'Updated Alt']);

        $screenSizes = config('settings.screenSizes_1');

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $media->filename,
                'alt' => 'Updated Alt',
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::IMAGE->value,
                'is_primary' => true,
                'is_active' => true,
            ]);
        }
    }

    public function test_validates_required_fields()
    {
        ProductFactory::new()->create();

        $route = route('admin-api.products.media_upload');
        $response = $this->post($route, []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['product_id', 'alt', 'type']);
    }
}
