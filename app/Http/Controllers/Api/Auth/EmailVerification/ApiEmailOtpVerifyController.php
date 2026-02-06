<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth\EmailVerification;

use App\Exceptions\Api\Auth\VerifyEmailException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmailVerificationJob;
use App\Services\Api\Auth\EmailOtpService;
use App\Services\ApiResponserService;
use Exception;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

class ApiEmailOtpVerifyController extends Controller
{
    /**
     * Handle verify email page api.
     */
    public function show(Request $request)
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return (new ApiResponserService)
                ->errorResponse(message: __('Email already verified.'), code: 400);
        }

        // Send otp mail again if not sent before
        dispatch(new SendEmailVerificationJob($user))->onQueue('emails');

        return (new ApiResponserService)
            ->successResponse([
                'email' => $user?->email,
            ]);
    }

    /**
     * Handle verification after OTP submitted.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string',
        ]);

        $user = $request->user();

        try {
            if ((new EmailOtpService)->verifyEmailPin($user->email, $request->input('otp'))) {
                if ($user->hasVerifiedEmail()) {
                    return (new ApiResponserService)
                        ->errorResponse(message: __('Email already verified.'), code: 400);
                }
                // Set email as verified
                $user->markEmailAsVerified();

                event(new Verified($user));

                return (new ApiResponserService)
                    ->successResponse(message: __('Email verified successfully.'));
            }
        } catch (VerifyEmailException $ex) {
            return (new ApiResponserService)
                ->errorResponse(message: $ex->getMessage(), code: 404);
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
