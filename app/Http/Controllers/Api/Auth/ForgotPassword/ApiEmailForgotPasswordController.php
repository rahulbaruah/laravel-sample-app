<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth\ForgotPassword;

use App\Exceptions\Api\Auth\VerifyEmailException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiEmailForgotPasswordRequest;
use App\Repositories\ApiAuth\UserEmailAuthRepository;
use App\Services\Api\Auth\EmailOtpService;
use App\Services\ApiResponserService;
use Exception;

class ApiEmailForgotPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiEmailForgotPasswordRequest $request)
    {
        $validated = $request->validated();

        $userExist = app(UserEmailAuthRepository::class)->checkEmailUserExists($validated['email']);

        if ($userExist) {
            // For E2E testing purposes - Test user
            if (app()->environment('testing')) {
                $testUsers = config('settings.test_users');
                foreach ($testUsers as $testUser) {
                    if ($validated['email'] === $testUser['email']) {
                        return (new ApiResponserService)
                            ->successResponse(message: __('Please check your email for the code.'));
                    }
                }
            }

            try {
                (new EmailOtpService)->sendOtp($validated['email'], true);

                return (new ApiResponserService)
                    ->successResponse(message: __('Please check your email for the code.'));
            } catch (VerifyEmailException $ex) {
                return (new ApiResponserService)
                    ->errorResponse(message: $ex->getMessage());
            } catch (Exception $ex) {
                throw CustomException::internalException($ex->getMessage());
            }
        }

        return (new ApiResponserService)
            ->errorResponse(message: __('This email does not exist.'), code: 404);
    }
}
