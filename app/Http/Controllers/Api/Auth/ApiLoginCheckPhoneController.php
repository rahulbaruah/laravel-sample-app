<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Contracts\ApiAuth\AuthCheckRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiLoginCheckRequest;
use App\Services\ApiResponserService;

class ApiLoginCheckPhoneController extends Controller
{
    public function __construct(private AuthCheckRepositoryInterface $authCheckRepository) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiLoginCheckRequest $request)
    {
        $validated = $request->validated();

        if ($this->authCheckRepository->checkPhoneExists($validated['phone'])) {
            return (new ApiResponserService)
                ->successResponse(message: __('Phone check successful.'));
        }

        return (new ApiResponserService)
            ->errorResponse(message: __('auth.phone_does_not_exist'), code: 404);
    }
}
