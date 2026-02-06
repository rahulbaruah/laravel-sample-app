<?php
declare(strict_types=1);

namespace App\Exceptions\AuthExceptions;

use App\Exceptions\CustomException;

class InvalidTokenException extends CustomException
{
    public static function invalidToken()
    {
        return new self(__('auth.invalid_token'), 401);
    }
}
