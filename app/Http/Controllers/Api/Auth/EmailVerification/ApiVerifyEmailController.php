<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth\EmailVerification;

use App\Http\Controllers\Controller;
use App\Services\ApiResponserService;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class ApiVerifyEmailController extends Controller
{
    /**
     * Handle approve email verification with url link.
     */
    public function __invoke(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return (new ApiResponserService)
                ->errorResponse(message: __('Email already verified.'), code: 400);
        }

        $request->fulfill();

        return (new ApiResponserService)
            ->successResponse(message: __('Email verified successfully.'));
    }
}
