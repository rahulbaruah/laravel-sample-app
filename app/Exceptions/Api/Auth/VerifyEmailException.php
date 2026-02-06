<?php
declare(strict_types=1);

namespace App\Exceptions\Api\Auth;

use App\Exceptions\CustomException;

class VerifyEmailException extends CustomException
{
    public static function invalidPin()
    {
        return new self(__('auth.invalid_pin'), 400);
    }

    public static function pinExpired()
    {
        return new self(__('auth.pin_expired'), 400);
    }

    public static function emailDoesNotExist()
    {
        return new self(__('auth.email_does_not_exist'), 400);
    }

    public static function emailDoesNotExistPasswordResets()
    {
        return new self(__('auth.email_does_not_exist_password_resets'), 400);
    }

    public static function timeLeft(string $timeleft)
    {
        return new self(__('auth.time_left', ['sec' => $timeleft]), 400);
    }

    public static function otpAttemptLimitExceeded(string $timeleft)
    {
        return new self(__('auth.otp_attempt_limit_exceeded', ['timeleft' => $timeleft]), 400);
    }
}
