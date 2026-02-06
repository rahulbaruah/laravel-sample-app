<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\ApiRegister\PhoneOtpTokenCheckAction;
use App\Exceptions\Api\Auth\ApiLoginException;
use App\Exceptions\AuthExceptions\InvalidTokenException;
use App\Exceptions\AuthExceptions\RevokedTokenException;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiPhoneOtpTokenCheckRequest;
use App\Services\ApiResponserService;
use Exception;

class ApiPhoneOtpTokenCheckController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ApiPhoneOtpTokenCheckRequest $request)
    {
        $validated = $request->validated();

        try {
            if (app(PhoneOtpTokenCheckAction::class)->execute($validated['token'], $validated['phone'])) {
                return (new ApiResponserService)
                    ->successResponse(message: __('Token verified successfully.'));
            }
        } catch (InvalidTokenException $ex) {
            throw InvalidTokenException::invalidToken();
        } catch (RevokedTokenException $ex) {
            throw RevokedTokenException::revokedToken();
        } catch (ApiLoginException $ex) {
            throw ApiLoginException::invalidPhone();
        } catch (Exception $ex) {
            throw CustomException::internalException($ex->getMessage());
        }

        return (new ApiResponserService)
            ->errorResponse(message: __('auth.invalid_token'), code: 404);
    }
}
