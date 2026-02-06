<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Checkout;

use App\DTO\UserShippingAddressDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UserShippingAddress\UserShippingAddressRequest;
use App\Repositories\ApiRepositories\UserShippingAddress\ApiUserShippingAddressRepository;
use App\Services\ApiResponserService;
use Illuminate\Support\Facades\Auth;

class ApiShippingAddressCheckoutController extends Controller
{
    public function __construct(
        private ApiUserShippingAddressRepository $apiUserShippingAddressRepository,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(UserShippingAddressRequest $request)
    {
        $validated = $request->validated();

        $validated['user_id'] = Auth::user()->id;

        $this->apiUserShippingAddressRepository->storeToCartUserShippingAddress(new UserShippingAddressDTO($validated));

        return (new ApiResponserService)->successResponse(message: __('Shipping address added successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserShippingAddressRequest $request, int $id)
    {
        $validated = $request->validated();

        $validated['user_id'] = Auth::user()->id;

        $this->apiUserShippingAddressRepository->updateToCartUserShippingAddress(new UserShippingAddressDTO($validated), $id);

        return (new ApiResponserService)->successResponse(message: __('Shipping address added successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
