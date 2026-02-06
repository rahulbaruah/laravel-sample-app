<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Account\Wishlist;

use App\DTO\Wishlist\WishlistDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Account\WishlistRequest;
use App\Http\Resources\ApiResources\Account\Wishlist\ApiWishlistPaginationResource;
use App\Repositories\ApiRepositories\Wishlist\ApiWishlistRepository;
use App\Services\ApiResponserService;
use Exception;
use Illuminate\Support\Facades\Auth;

// NOTE: This controller is to be used in future to create custom wishlists. Currently, only default wishlist is used.
class ApiWishlistController extends Controller
{
    public function __construct(
        private ApiWishlistRepository $apiWishlistRepository,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new ApiWishlistPaginationResource($this->apiWishlistRepository->index());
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
    public function store(WishlistRequest $request)
    {
        $validated = $request->validated();

        $wishlistDto = new WishlistDTO([
            'list_name' => $validated['list_name'],
            'user_id' => Auth::user()->id,
        ]);

        $this->apiWishlistRepository->store($wishlistDto);

        return (new ApiResponserService)->successResponse(message: __('Wishlist created successfully.'));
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
    public function update(WishlistRequest $request, int $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        try {
            $this->apiWishlistRepository->destroy($id);

            return (new ApiResponserService)->successResponse(message: __('Wishlist removed successfully.'));
        } catch (Exception $e) {
            return (new ApiResponserService)->errorResponse(message: __('Unable to remove wishlist. Please try later.'));
        }
    }
}
