<?php
declare(strict_types=1);

namespace App\Exceptions\FileUploadExceptions;

use App\Exceptions\CustomException;

class FileUploadException extends CustomException
{
    public static function uploadError()
    {
        return new self(__('misc.upload_error'), 409);
    }
}
