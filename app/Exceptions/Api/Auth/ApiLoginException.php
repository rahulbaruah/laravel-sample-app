<?php
declare(strict_types=1);

namespace App\Exceptions\Api\Auth;

use App\Exceptions\CustomException;

class ApiLoginException extends CustomException
{
    public static function invalidPhone()
    {
        return new self(__('auth.invalid_phone'), 401);
    }

    public static function invalidEmail()
    {
        return new self(__('auth.invalid_email'), 401);
    }

    public static function invalidPassword()
    {
        return new self(__('auth.invalid_password'), 401);
    }
}
