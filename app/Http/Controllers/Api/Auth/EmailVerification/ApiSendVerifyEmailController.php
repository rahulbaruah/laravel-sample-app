<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth\EmailVerification;

use App\Events\UserRegistered;
use App\Http\Controllers\Controller;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;

class ApiSendVerifyEmailController extends Controller
{
    /**
     * Handle send email verification mail.
     */
    public function __invoke(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return (new ApiResponserService)
                ->errorResponse(message: __('Email already verified.'), code: 400);
        }

        // $request->user()->sendEmailVerificationNotification();
        event(new UserRegistered($request->user()));

        return (new ApiResponserService)
            ->successResponse(message: __('Verification email sent!'));
    }
}
