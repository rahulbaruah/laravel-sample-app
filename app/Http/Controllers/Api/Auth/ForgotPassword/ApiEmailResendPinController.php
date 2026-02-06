<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth\ForgotPassword;

use App\Exceptions\Api\Auth\VerifyEmailException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiEmailResendPinRequest;
use App\Services\Api\Auth\EmailOtpService;
use App\Services\ApiResponserService;
use Exception;

class ApiEmailResendPinController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiEmailResendPinRequest $request)
    {
        try {
            $validated = $request->validated();

            (new EmailOtpService)->sendOtp($validated['email'], true);

            return (new ApiResponserService)
                ->successResponse(message: __('Verification mail has been resent.'));
        } catch (VerifyEmailException $ex) {
            return (new ApiResponserService)
                ->errorResponse(message: $ex->getMessage(), code: 404);
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }
    }
}
