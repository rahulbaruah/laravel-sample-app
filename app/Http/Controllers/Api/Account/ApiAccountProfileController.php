<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Account;

use App\DTO\Account\UserProfileDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Account\UserProfileRequest;
use App\Http\Resources\ApiResources\Account\ApiUserProfileResource;
use App\Repositories\ApiRepositories\Account\ApiUserProfileRepository;
use App\Services\ApiResponserService;

class ApiAccountProfileController extends Controller
{
    public function __construct(
        private ApiUserProfileRepository $apiUserProfileRepository,
    ) {}

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $userProfile = new ApiUserProfileResource($this->apiUserProfileRepository->view());

        return (new ApiResponserService)->successResponse($userProfile);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        return $this->show();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserProfileRequest $request)
    {
        $this->apiUserProfileRepository->update(new UserProfileDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Profile updated successfully.'));
    }
}
