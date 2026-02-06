<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Account\Wishlist;

use App\DTO\Wishlist\WishlistItemDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Account\WishlistItemRequest;
use App\Http\Resources\ApiResources\Account\Wishlist\ApiWishlistItemPaginationResource;
use App\Repositories\ApiRepositories\Wishlist\ApiWishlistItemRepository;
use App\Services\ApiResponserService;
use Exception;

class ApiWishlistItemController extends Controller
{
    public function __construct(
        private ApiWishlistItemRepository $apiWishlistItemRepository,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wishlistItems = $this->apiWishlistItemRepository->index();

        return $wishlistItems ?
                new ApiWishlistItemPaginationResource($this->apiWishlistItemRepository->index())
                : (new ApiResponserService)->errorResponse(__('No Wishlist Items Found.'), 404);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(WishlistItemRequest $request)
    {
        $validated = $request->validated();

        $wishlistItemDto = new WishlistItemDTO([
            'product_id' => $validated['product_id'],
        ]);

        $this->apiWishlistItemRepository->store($wishlistItemDto);

        return (new ApiResponserService)->successResponse(message: __('Product successfully added to wishlist.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(WishlistItemRequest $request, int $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $productId)
    {
        try {
            $this->apiWishlistItemRepository->destroy($productId);

            return (new ApiResponserService)->successResponse(message: __('Item removed from wishlist successfully.'));
        } catch (Exception $e) {
            return (new ApiResponserService)->errorResponse(message: __('Unable to remove item from wishlist. Please try later.'));
        }
    }
}
