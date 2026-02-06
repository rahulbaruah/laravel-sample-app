<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResources\Product\ApiProductB2bResource;
use App\Repositories\ApiRepositories\Product\ApiProductB2bPriceRepository;
use App\Services\ApiResponserService;
use Cache;
use Illuminate\Http\Request;

class ApiProductB2bDetailsController extends Controller
{
    public function __construct(
        private ApiProductB2bPriceRepository $productB2bRepository
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, int $id)
    {
        $productB2bCollection = Cache::rememberForever('productB2bdetails:'.$id, function () use ($id) {
            return $this->productB2bRepository->view($id);
        });

        $user = auth('sanctum')->user();

        if (! $productB2bCollection || $productB2bCollection->isEmpty()) {
            $data = [
                'product_b2b_prices' => [],
                'authenticated' => $user ? true : false,
                'name' => $user?->name,
                'email' => $user?->email,
                'phone' => $user?->phone,
                'unit' => '',
            ];

            // return (new ApiResponserService)->errorResponse(__('Product B2b details not found.'), 404, $data);
        } else {
            $data = [
                'product_b2b_prices' => ApiProductB2bResource::collection($productB2bCollection),
                'authenticated' => $user ? true : false,
                'name' => $user?->name,
                'email' => $user?->email,
                'phone' => $user?->phone,
                'unit' => $productB2bCollection[0]->unit,
            ];
        }

        return (new ApiResponserService)->successResponse($data);
    }
}
