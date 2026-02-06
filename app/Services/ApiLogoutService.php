<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Auth;

class ApiLogoutService
{
    public static function logout()
    {
        try {
            /** @disregard */
            Auth::user()?->currentAccessToken()?->delete();

            return ApiResponserService::successResponse(message: __('Logout successful.'));
        } catch (Exception $e) {
            return ApiResponserService::errorResponse($e->getMessage());
        }
    }

    public static function logoutAllDevices()
    {
        try {
            Auth::user()->tokens()->delete();

            return ApiResponserService::successResponse(message: __('Logout all devices successful.'));
        } catch (Exception $e) {
            return ApiResponserService::errorResponse($e->getMessage());
        }
    }
}
