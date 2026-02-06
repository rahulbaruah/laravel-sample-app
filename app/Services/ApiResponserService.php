<?php

declare(strict_types=1);

namespace App\Services;

class ApiResponserService
{
    public static function successResponse($data = [], ?string $message = null, ?int $code = 200)
    {
        return response()->json([
            'success' => true,
            'status' => 'Success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public static function errorResponse(?string $message = null, ?int $code = 500, $data = null)
    {
        return response()->json([
            'success' => false,
            'status' => 'Error',
            'message' => $message ?? __('An error has occurred.'),
            'data' => $data,
        ], $code);
    }
}
