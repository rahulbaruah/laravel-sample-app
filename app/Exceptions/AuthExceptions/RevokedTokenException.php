<?php
declare(strict_types=1);

namespace App\Exceptions\AuthExceptions;

use App\Exceptions\CustomException;

class RevokedTokenException extends CustomException
{
    public static function revokedToken()
    {
        return new self(__('auth.revoked_token'), 401);
    }
}
