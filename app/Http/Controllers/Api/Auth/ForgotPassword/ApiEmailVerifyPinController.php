<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth\ForgotPassword;

use App\Actions\Auth\GenerateUserAuthTokenAction;
use App\Exceptions\Api\Auth\ApiLoginException;
use App\Exceptions\Api\Auth\VerifyEmailException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiEmailVerifyPinRequest;
use App\Http\Resources\AuthTokenResource;
use App\Services\Api\Auth\EmailOtpService;
use App\Services\ApiResponserService;
use Exception;

// Used in verifying email pin during forgot password flow (Unauthenticated)
class ApiEmailVerifyPinController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiEmailVerifyPinRequest $request)
    {
        $validated = $request->validated();

        try {
            if ((new EmailOtpService)->verifyEmailPin($validated['email'], $validated['pin'])) {
                $authToken = app(GenerateUserAuthTokenAction::class)
                    ->generateFromEmail($validated['email']);

                return new AuthTokenResource([
                    'auth_token' => $authToken,
                ]);

                // return (new ApiResponserService)
                //     ->successResponse(message: __('You can now reset your password'));
            }
        } catch (VerifyEmailException $ex) {
            return (new ApiResponserService)
                ->errorResponse(message: $ex->getMessage(), code: 404);
        } catch (ApiLoginException $ex) {
            return (new ApiResponserService)
                ->errorResponse(message: $ex->getMessage(), code: 400);
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
