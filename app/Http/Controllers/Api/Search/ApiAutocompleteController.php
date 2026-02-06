<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Search;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Search\ApiAutocompleteResource;
use App\Repositories\ApiRepositories\Product\ApiProductRepository;
use Illuminate\Http\Request;

use function strlen;

class ApiAutocompleteController extends Controller
{
    public function __construct(
        private ApiProductRepository $productRepository,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $searchStr = trim($request->input('q'));

        if (strlen($searchStr) > 1) {
            return ApiAutocompleteResource::collection(
                $this->productRepository->autocomplete($searchStr)
            );
        }
    }

    public function TestAutocomplete(Request $request)
    {
        $searchStr = trim($request->input('q') ?? 'cane');

        return $this->productRepository->autocomplete($searchStr);
    }
}
