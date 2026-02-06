<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\UserShippingAddress;

use App\DTO\UserShippingAddressDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UserShippingAddress\UserShippingAddressRequest;
use App\Http\Resources\ApiResources\UserShippingAddress\ApiUserShippingAddressResource;
use App\Repositories\ApiRepositories\UserShippingAddress\ApiUserShippingAddressRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ApiUserShippingAddressController extends Controller
{
    public function __construct(
        private ApiUserShippingAddressRepository $apiUserShippingAddressRepository,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ApiUserShippingAddressResource::collection($this->apiUserShippingAddressRepository->index());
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
    public function store(UserShippingAddressRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validated['user_id'] = Auth::user()->id;

        $this->apiUserShippingAddressRepository->store(new UserShippingAddressDTO($validated));

        return (new ApiResponserService)->successResponse(message: __('Shipping address added successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $userShippingAddress = new ApiUserShippingAddressResource($this->apiUserShippingAddressRepository->view($id));

        return (new ApiResponserService)->successResponse($userShippingAddress);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): JsonResponse
    {
        return $this->show($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserShippingAddressRequest $request, int $id)
    {
        $this->apiUserShippingAddressRepository->update(new UserShippingAddressDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Shipping address updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        // if ($this->apiUserShippingAddressRepository->destroy($id)) {
        //     return (new ApiResponserService)->successResponse(message: __('Shipping address deleted successfully.'));
        // }

        // return (new ApiResponserService)->errorResponse(message: __('Shipping address cannot be deleted.'));
    }
}
