<?php

declare(strict_types=1);

namespace Tests\Feature\Admin\ProductCategory;

use App\Models\ProductCategory\ProductCategory;
use App\Models\ProductCategory\ProductCategoryImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCategoryImageUploadControllerTest extends TestCase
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

    public function test_upload_new_main_image_and_alt_create(): void
    {
        $productCategory = ProductCategory::factory()->withoutCallbacks()->create();

        // $image = UploadedFile::fake()->image('category.jpg', 800, 800);

        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'category.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'image' => $image,
            'type' => 'main',
            'alt' => 'Test Alt',
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filename',
                    'path',
                    'alt',
                    'width',
                    'height',
                    'mime_type',
                    'screen_size',
                    'type',
                ],
            ]);

        Storage::disk('s3')->assertExists(removeDomainFromUrl($response->json('data.path')));

        Storage::disk('s3')->assertCount(dirname(removeDomainFromUrl($response->json('data.path'))), 1);

        $this->assertDatabaseHas('product_category_images', [
            'product_category_id' => $productCategory->id,
            'alt' => 'Test Alt',
            'type' => 'main',
        ]);
    }

    public function test_upload_new_banner_image_and_alt_create(): void
    {
        $productCategory = ProductCategory::factory()->withoutCallbacks()->create();

        // $image = UploadedFile::fake()->image('category.jpg', 800, 800);

        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'category.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'image' => $image,
            'type' => 'banner',
            'alt' => 'Test Alt',
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filename',
                    'path',
                    'alt',
                    'width',
                    'height',
                    'mime_type',
                    'screen_size',
                    'type',
                ],
            ]);

        Storage::disk('s3')->assertExists(removeDomainFromUrl($response->json('data.path')));

        Storage::disk('s3')->assertCount(dirname(removeDomainFromUrl($response->json('data.path'))), 1);

        $this->assertDatabaseHas('product_category_images', [
            'product_category_id' => $productCategory->id,
            'alt' => 'Test Alt',
            'type' => 'banner',
        ]);
    }

    public function test_upload_main_image_and_alt_update(): void
    {
        $productCategory = ProductCategory::factory()->create();

        // $image = UploadedFile::fake()->image('category.jpg', 800, 800);

        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'category.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'image' => $image,
            'type' => 'main',
            'alt' => 'Test Alt',
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filename',
                    'path',
                    'alt',
                    'width',
                    'height',
                    'mime_type',
                    'screen_size',
                    'type',
                ],
            ]);

        Storage::disk('s3')->assertExists(removeDomainFromUrl($response->json('data.path')));

        Storage::disk('s3')->assertCount(dirname(removeDomainFromUrl($response->json('data.path'))), 1);

        $this->assertDatabaseHas('product_category_images', [
            'product_category_id' => $productCategory->id,
            'alt' => 'Test Alt',
            'type' => 'main',
        ]);
    }

    public function test_update_banner_image_and_alt_update(): void
    {
        $productCategory = ProductCategory::factory()->create();

        // $image = UploadedFile::fake()->image('category.jpg', 800, 800);

        $imagePath = storage_path('app/test_image.jpg'); // Adjust path as needed
        $imageContent = file_get_contents($imagePath);
        $image = UploadedFile::fake()->createWithContent(
            'category.jpg', // The desired filename for the fake upload
            $imageContent,
            'image/jpeg' // The MIME type of the image
        );

        $payload = [
            'image' => $image,
            'type' => 'banner',
            'alt' => 'Test Alt',
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filename',
                    'path',
                    'alt',
                    'width',
                    'height',
                    'mime_type',
                    'screen_size',
                    'type',
                ],
            ]);

        Storage::disk('s3')->assertExists(removeDomainFromUrl($response->json('data.path')));

        Storage::disk('s3')->assertCount(dirname(removeDomainFromUrl($response->json('data.path'))), 1);

        $this->assertDatabaseHas('product_category_images', [
            'product_category_id' => $productCategory->id,
            'alt' => 'Test Alt',
            'type' => 'banner',
        ]);
    }

    public function test_update_main_alt_only_success(): void
    {
        $productCategory = ProductCategory::factory()->withoutCallbacks()->create();
        $image = ProductCategoryImage::factory()->create([
            'product_category_id' => $productCategory->id,
            'type' => 'main',
            'alt' => 'Old Alt',
        ]);

        $payload = [
            'type' => 'main',
            'alt' => 'New Alt',
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'alt' => 'New Alt',
                'type' => 'main',
            ]);

        $this->assertDatabaseHas('product_category_images', [
            'product_category_id' => $productCategory->id,
            'alt' => 'New Alt',
            'type' => 'main',
        ]);
    }

    public function test_update_banner_alt_only_success(): void
    {
        $productCategory = ProductCategory::factory()->withoutCallbacks()->create();
        $image = ProductCategoryImage::factory()->create([
            'product_category_id' => $productCategory->id,
            'type' => 'banner',
            'alt' => 'Old Alt',
        ]);

        $payload = [
            'type' => 'banner',
            'alt' => 'New Alt',
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'alt' => 'New Alt',
                'type' => 'banner',
            ]);

        $this->assertDatabaseHas('product_category_images', [
            'product_category_id' => $productCategory->id,
            'alt' => 'New Alt',
            'type' => 'banner',
        ]);
    }

    public function test_validation_error_for_missing_image(): void
    {
        $productCategory = ProductCategory::factory()->create();
        $payload = [
            'type' => 'main',
            'alt' => 'Test Alt',
            'image_exist' => false,
        ];

        $response = $this->postJson(route('admin-api.product_category_images.product_category_image_upload', $productCategory->id), $payload);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['image']);
    }
}
