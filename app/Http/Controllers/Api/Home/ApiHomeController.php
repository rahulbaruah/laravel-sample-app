<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Home;

use App\Actions\FeaturedListProductsAction;
use App\DTO\MetaDTO;
use App\Http\Controllers\Controller;
use App\Repositories\ApiRepositories\ApiFeaturedListRepository;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ApiHomeController extends Controller
{
    public function __construct(
        private ApiFeaturedListRepository $featuredListRepository,
        private ApiProductRepository $productRepository,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $homeFeaturedLists = Cache::rememberForever('home_featured_lists', function () {
            $featuredListProductsAction = new FeaturedListProductsAction(
                $this->productRepository,
                $this->featuredListRepository
            );
            $featuredListArr = [];
            // Get only the first featured list ID for the home page
            $featuredLists = $this->featuredListRepository->get_home_featured_lists(0, 1);
            foreach ($featuredLists as $featured_list_id_collection) {
                $featuredListId = $featured_list_id_collection->id;
                array_push($featuredListArr, $featuredListProductsAction->execute($featuredListId));
            }

            return $featuredListArr;
        });

        $meta = [
            'title' => settingValue('HOME_META_TITLE'),
            'description' => settingValue('HOME_META_DESCRIPTION'),
            'keywords' => settingValue('HOME_META_KEYWORDS'),
            'image' => settingValue('HOME_META_IMAGE'),
        ];

        $data = [
            'featured_lists' => $homeFeaturedLists,
            'meta' => (new MetaDTO($meta))->toArray(),
        ];

        return (new ApiResponserService)->successResponse($data);
    }
}
