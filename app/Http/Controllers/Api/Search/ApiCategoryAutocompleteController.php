<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Search;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Search\ApiCategoryAutocompleteResource;
use App\Repositories\ApiRepositories\ProductCategory\ApiProductCategoryRepository;
use Illuminate\Http\Request;

use function strlen;

class ApiCategoryAutocompleteController extends Controller
{
    public function __construct(
        private ApiProductCategoryRepository $productCategoryRepository,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $searchStr = trim($request->input('q'));

        if (strlen($searchStr) > 2) {
            return ApiCategoryAutocompleteResource::collection(
                $this->productCategoryRepository->autocomplete($searchStr)
            );
        }
    }
}
