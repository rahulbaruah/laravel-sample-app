<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\Product;

use App\Contracts\Product\ProductMediaInterface;
use App\Enums\Product\MediaTypeEnum;
use App\Events\Product\ProductVideoProcessed;
use App\Models\Product\ProductMedia;
use App\Models\User;
use Database\Factories\Product\ProductFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductVideoUploadControllerTest extends TestCase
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

    public function test_uploads_product_video_with_video_poster_and_creates_media()
    {
        $product = ProductFactory::new()->withoutCallbacks()->create();

        $videoPath = storage_path('app/test_video_1920_1080_25fps.mp4');
        $fileContent = file_get_contents($videoPath);
        $fakeVideo = UploadedFile::fake()->createWithContent('product_video.mp4', $fileContent, 'video/mp4');

        // Video Poster Upload Test
        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'video_poster.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'product_id' => $product->id,
            'video' => $fakeVideo,
            'video_poster' => $image,
            'alt' => 'Test Video Alt',
            'type' => MediaTypeEnum::VIDEO->value,
            // 'is_primary' => true,
            'is_active' => true,
        ];

        Event::fake();

        $route = route('admin-api.products.video_upload');
        $response = $this->post($route, $payload);
        $response->assertSuccessful();
        // $response->assertJsonFragment(['message' => __('Video is being processed.')]);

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

        Event::assertDispatched(ProductVideoProcessed::class);

        $productMediaRepository = app(ProductMediaInterface::class);

        $media = $productMediaRepository->findByAlt('Test Video Alt');

        $screenSizes = config('settings.screenSizes_video');

        // $videoPosterResponsePath = removeDomainFromUrl($response->json('data.video_poster'));

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $actualMedia = $productMediaRepository->findByScreenSizeAndFilename(
                $product->id,
                $screenSize,
                $media->filename
            );

            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $actualMedia->filename,
                'alt' => 'Test Video Alt',
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::VIDEO->value,
                'video_poster' => removeDomainFromUrl($actualMedia->video_poster),
                'is_active' => true,
                // 'is_primary' => true,
            ]);

            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->path));
            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->video_poster));
        }
    }

    public function test_uploads_product_video_without_video_poster_and_creates_media()
    {
        $product = ProductFactory::new()->withoutCallbacks()->create();

        $videoPath = storage_path('app/test_video_1920_1080_25fps.mp4');
        $fileContent = file_get_contents($videoPath);
        $fakeVideo = UploadedFile::fake()->createWithContent('product_video.mp4', $fileContent, 'video/mp4');

        $payload = [
            'product_id' => $product->id,
            'video' => $fakeVideo,
            'alt' => 'Test Video Alt',
            'type' => MediaTypeEnum::VIDEO->value,
            // 'is_primary' => true,
            'is_active' => true,
        ];

        Event::fake();

        $route = route('admin-api.products.video_upload');
        $response = $this->post($route, $payload);
        $response->assertSuccessful();
        // $response->assertJsonFragment(['message' => __('Video is being processed.')]);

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

        Event::assertDispatched(ProductVideoProcessed::class);

        $productMediaRepository = app(ProductMediaInterface::class);

        $media = $productMediaRepository->findByAlt('Test Video Alt');

        $screenSizes = config('settings.screenSizes_video');

        // $videoPosterResponsePath = removeDomainFromUrl($response->json('data.video_poster'));

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $actualMedia = $productMediaRepository->findByScreenSizeAndFilename(
                $product->id,
                $screenSize,
                $media->filename
            );

            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $actualMedia->filename,
                'alt' => 'Test Video Alt',
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::VIDEO->value,
                'video_poster' => removeDomainFromUrl($actualMedia->video_poster),
                'is_active' => true,
                // 'is_primary' => true,
            ]);

            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->path));
            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->video_poster));
        }
    }

    public function test_uploads_product_video_with_video_poster_and_updates_media()
    {
        $product = ProductFactory::new()->create();
        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::VIDEO->value)
                        ->first();

        $productMediaRepository = app(ProductMediaInterface::class);
        $prevProductMedias = $productMediaRepository->getAllMedia($media->id);

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->path));
        }

        $videoPath = storage_path('app/test_video_1920_1080_25fps.mp4');
        $fileContent = file_get_contents($videoPath);
        $fakeVideo = UploadedFile::fake()->createWithContent('product_video.mp4', $fileContent, 'video/mp4');

        // Video Poster Upload Test
        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $videoPosterImage = UploadedFile::fake()->createWithContent(
            'video_poster.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'product_id' => $product->id,
            'video' => $fakeVideo,
            'video_poster' => $videoPosterImage,
            'alt' => 'Test Video Alt Update',
            'type' => MediaTypeEnum::VIDEO->value,
            // 'is_primary' => true,
            'is_active' => true,
        ];

        Event::fake();

        $route = route('admin-api.products.video_upload', ['mediaId' => $media->id]);
        $response = $this->post($route, $payload);
        $response->assertSuccessful();
        // $response->assertJsonFragment(['message' => __('Video is being processed.')]);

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

        Event::assertDispatched(ProductVideoProcessed::class);

        // Get the latest media record
        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::VIDEO->value)
                        ->where('alt', 'Test Video Alt Update')
                        ->first();

        $productMediaRepository = app(ProductMediaInterface::class);

        $screenSizes = config('settings.screenSizes_video');

        // $productMedias = $productMediaRepository->getAllMedia($response->json('data.id'));

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $actualMedia = $productMediaRepository->findByScreenSizeAndFilename(
                $product->id,
                $screenSize,
                $media->filename
            );

            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $actualMedia->filename,
                // 'path' => removeDomainFromUrl($response->json('data.path')),
                'alt' => 'Test Video Alt Update',
                // 'width' => $response->json('data.width'),
                // 'height' => $response->json('data.height'),
                // 'mime_type' => $response->json('data.mime_type'),
                'screen_size' => $actualMedia->screen_size,
                'type' => MediaTypeEnum::VIDEO->value,
                'video_poster' => removeDomainFromUrl($actualMedia->video_poster),
                // 'video_poster_width' => $response->json('data.video_poster_width'),
                // 'video_poster_height' => $response->json('data.video_poster_height'),
                // 'is_primary' => true,
                'is_active' => true,
            ]);

            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->path));
            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->video_poster));
        }

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->path));
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->video_poster));
        }
    }

    public function test_uploads_product_video_without_video_poster_and_updates_media()
    {
        $product = ProductFactory::new()->create();
        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::VIDEO->value)
                        ->first();

        $productMediaRepository = app(ProductMediaInterface::class);
        $prevProductMedias = $productMediaRepository->getAllMedia($media->id);

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->path));
        }

        $videoPath = storage_path('app/test_video_1920_1080_25fps.mp4');
        $fileContent = file_get_contents($videoPath);
        $fakeVideo = UploadedFile::fake()->createWithContent('product_video.mp4', $fileContent, 'video/mp4');

        $payload = [
            'product_id' => $product->id,
            'video' => $fakeVideo,
            'alt' => 'Test Video Alt Update',
            'type' => MediaTypeEnum::VIDEO->value,
            // 'is_primary' => true,
            'is_active' => true,
        ];

        Event::fake();

        $route = route('admin-api.products.video_upload', ['mediaId' => $media->id]);
        $response = $this->post($route, $payload);
        $response->assertSuccessful();
        // $response->assertJsonFragment(['message' => __('Video is being processed.')]);

        // $response->getContent();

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

        Event::assertDispatched(ProductVideoProcessed::class);

        // Get the latest media record
        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::VIDEO->value)
                        ->where('alt', 'Test Video Alt Update')
                        ->first();

        $productMediaRepository = app(ProductMediaInterface::class);

        $screenSizes = config('settings.screenSizes_video');

        // $productMedias = $productMediaRepository->getAllMedia($response->json('data.id'));

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $actualMedia = $productMediaRepository->findByScreenSizeAndFilename(
                $product->id,
                $screenSize,
                $media->filename
            );

            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $actualMedia->filename,
                // 'path' => removeDomainFromUrl($response->json('data.path')),
                'alt' => 'Test Video Alt Update',
                // 'width' => $response->json('data.width'),
                // 'height' => $response->json('data.height'),
                // 'mime_type' => $response->json('data.mime_type'),
                'screen_size' => $actualMedia->screen_size,
                'type' => MediaTypeEnum::VIDEO->value,
                'video_poster' => removeDomainFromUrl($actualMedia->video_poster),
                // 'video_poster_width' => $response->json('data.video_poster_width'),
                // 'video_poster_height' => $response->json('data.video_poster_height'),
                // 'is_primary' => true,
                'is_active' => true,
            ]);

            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->path));
            Storage::disk('s3')->assertExists(removeDomainFromUrl($actualMedia->video_poster));
        }

        foreach ($prevProductMedias as $productMedia) {
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->path));
            Storage::disk('s3')->assertMissing(removeDomainFromUrl($productMedia->video_poster));
        }
    }

    public function test_updates_media_alt_without_video()
    {
        $product = ProductFactory::new()->create();
        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::VIDEO->value)
                        ->first();
        $payload = [
            'product_id' => $product->id,
            'alt' => 'Updated Video Alt',
            'type' => MediaTypeEnum::VIDEO->value,
            // 'is_primary' => true,
            'is_active' => true,
            'video_exist' => true,
        ];
        $route = route('admin-api.products.video_upload', ['mediaId' => $media->id]);
        $response = $this->post($route, $payload);
        $response->assertStatus(200);

        $response->assertJsonFragment(['alt' => 'Updated Video Alt']);

        // $mediaTemp = ProductMedia::where('product_id', $product->id)
        //                 ->where('type', MediaTypeEnum::VIDEO->value)
        //                 ->first();

        $productMediaRepository = app(ProductMediaInterface::class);
        $productMedias = $productMediaRepository->getAllMedia($media->id);

        foreach ($productMedias as $productMedia) {
            $this->assertDatabaseHas('product_media', [
                'id' => $productMedia->id,
                'alt' => 'Updated Video Alt',
                'filename' => $productMedia->filename,
                'screen_size' => $productMedia->screen_size,
                'type' => MediaTypeEnum::VIDEO->value,
                // 'is_primary' => true,
                'is_active' => true,
            ]);
        }
    }

    public function test_updates_video_poster_without_video()
    {
        // $productMediaRepository = app(ProductMediaInterface::class);

        $product = ProductFactory::new()->create();

        $media = ProductMedia::where('product_id', $product->id)
                        ->where('type', MediaTypeEnum::VIDEO->value)
                        ->first();

        // $tempProductMedias = $productMediaRepository->getAllMedia($media->id);

        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $videoPoster = UploadedFile::fake()->createWithContent(
            'video_poster.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'product_id' => $product->id,
            'alt' => 'Updated Video Alt',
            'video_poster' => $videoPoster,
            'type' => MediaTypeEnum::VIDEO->value,
            'video_exist' => true,
        ];
        $route = route('admin-api.products.video_upload', ['mediaId' => $media->id]);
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
        $this->assertDatabaseHas('product_media', [
            'id' => $response->json('data.id'),
            'product_id' => $product->id,
            'filename' => $response->json('data.filename'),
            'path' => removeDomainFromUrl($response->json('data.path')),
            'alt' => 'Updated Video Alt',
            'width' => $response->json('data.width'),
            'height' => $response->json('data.height'),
            'mime_type' => $response->json('data.mime_type'),
            'screen_size' => $response->json('data.screen_size'),
            'type' => MediaTypeEnum::VIDEO->value,
            // 'is_primary' => true,
            'is_active' => true,
            'video_poster' => removeDomainFromUrl($response->json('data.video_poster')),
            'video_poster_width' => $response->json('data.video_poster_width'),
            'video_poster_height' => $response->json('data.video_poster_height'),
        ]);

        // $productMedias = $productMediaRepository->getAllMedia($media->id);

        // Storage::disk('s3')->assertExists(removeDomainFromUrl($response->json('data.video_poster')));

        $screenSizes = config('settings.screenSizes_video');

        $videoPosterResponsePath = removeDomainFromUrl($response->json('data.video_poster'));

        foreach ($screenSizes as $screenSize => $imgWidth) {
            $this->assertDatabaseHas('product_media', [
                'product_id' => $product->id,
                'filename' => $response->json('data.filename'),
                'screen_size' => $screenSize,
                'type' => MediaTypeEnum::VIDEO->value,
                'video_poster' => $videoPosterResponsePath ? str_replace('/xl/', '/'.$screenSize.'/', $videoPosterResponsePath) : '',
            ]);

            if ($videoPosterResponsePath) {
                Storage::disk('s3')->assertExists(removeDomainFromUrl(str_replace('/xl/', '/'.$screenSize.'/', $videoPosterResponsePath)));
            }
        }

        // foreach ($productMedias as $productMedia) {
        //     Storage::disk('s3')->assertExists(removeDomainFromUrl($productMedia->video_poster));
        // }
    }

    public function test_validates_required_fields()
    {
        ProductFactory::new()->create();
        $route = route('admin-api.products.video_upload');
        $response = $this->post($route, []);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['product_id', 'alt', 'type']);
    }
}
