<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

use function strlen;

class CustomException extends Exception
{
    public static function internalException(?string $message = null): static
    {
        if ($message && (strlen($message) > 3)) {
            return new static($message, 500);
        }

        return new static(__('auth.something_went_wrong'), 500);
    }
}
