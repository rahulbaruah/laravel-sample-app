<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Account;

use App\DTO\Account\UserPasswordDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Account\UserNewPasswordRequest;
use App\Repositories\ApiRepositories\Account\ApiUserProfileRepository;
use App\Services\ApiResponserService;

class ApiAccountPasswordController extends Controller
{
    public function __construct(
        private ApiUserProfileRepository $apiUserProfileRepository,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(UserNewPasswordRequest $request)
    {
        $validated = $request->validated();

        $passwordDto = new UserPasswordDTO($validated);

        if ($this->apiUserProfileRepository->updatePassword($passwordDto)) {
            return (new ApiResponserService)->successResponse(message: __('Password updated successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Previous password does not match.'), code: 422);
    }
}
