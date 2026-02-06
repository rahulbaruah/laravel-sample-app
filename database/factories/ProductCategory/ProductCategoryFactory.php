<?php
declare(strict_types=1);

namespace Database\Factories\ProductCategory;

use App\Models\ProductCategory\ProductCategory;
use App\Services\ProductCategory\ProductCategoryMediaUploadService;
use App\Traits\DisableFactoryCallbacks;
use Illuminate\Database\Eloquent\Factories\Factory;
use Smknstd\FakerPicsumImages\FakerPicsumImagesProvider;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductCategory>
 */
class ProductCategoryFactory extends Factory
{
    use DisableFactoryCallbacks;

    protected $model = ProductCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence,
            'description' => fake()->paragraph,
            'is_active' => fake()->boolean(80),
        ];
    }

    public function configure(): static
    {
        // $productCategoryImageUploadRepository = app(ProductCategoryImageUploadRepositoryInterface::class);
        // $productCategoryImageUploadRepository = new ProductCategoryImageUploadRepository;

        $faker = \Faker\Factory::create();
        $faker->addProvider(new FakerPicsumImagesProvider($faker));

        $screenSizes = config('settings.screenSizes_1');
        $types = ['main', 'banner'];

        return $this->afterMaking(
            function (ProductCategory $productCategory) {
            })
            ->afterCreating(
                function (ProductCategory $productCategory) use ($faker, $screenSizes, $types) {
                    $id = $productCategory->id;

                    foreach ($types as $type) {
                        $fakeImageSrc = $faker->image(dir: storage_path('/tmp/factory_images/product_category'), width: 800, height: 800);
                        $validatedRequest['type'] = $type;
                        $validatedRequest['alt'] = fake()->sentence;

                        foreach ($screenSizes as $screenSize=>$imgWidth) {
                            if ($fakeImageSrc) {
                                (new ProductCategoryMediaUploadService(
                                    $fakeImageSrc,
                                    $screenSize,
                                    $validatedRequest,
                                    $id,
                                    $imgWidth,
                                ))->mediaUploadProcess();
                            }
                        }
                    }

                    /* $fakeImageMain = $faker->image(dir: '/tmp', width: 500, height: 500);
                    if ($fakeImageMain) {
                        $validatedRequest = [
                            'type' => 'main',
                            'alt' => fake()->sentence,
                            'image' => $fakeImageMain,
                        ];
                        $productCategoryImageUploadRepository->update($validatedRequest, $productCategory->id);
                    }

                    $fakeImageBanner = $faker->image(dir: '/tmp', width: 700, height: 360);
                    $validatedRequest2 = [
                        'type' => 'banner',
                        'alt' => fake()->sentence,
                        'image' => $fakeImageBanner,
                    ];
                    $productCategoryImageUploadRepository->update($validatedRequest2, $productCategory->id); */
                }
            );
    }
}
