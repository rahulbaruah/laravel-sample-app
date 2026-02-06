<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\SocialAuthRequest;
use App\Services\ApiResponserService;
use Exception;

class ApiSocialAuthController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(SocialAuthRequest $request)
    {
        $validated = $request->validated();

        try {
            $data = [
                'auth_token' => app(GenerateUserAuthTokenAction::class)->generateFromOAuthToken(
                    $validated['access_token'],
                    $validated['provider']
                ),
            ];

            return (new ApiResponserService)
                ->successResponse($data, __('Authentication successful.'));
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
