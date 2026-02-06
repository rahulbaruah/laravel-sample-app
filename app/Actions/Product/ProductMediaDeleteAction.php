<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Exceptions\CustomException;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProductMediaDeleteAction
{
    public function execute(string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            Storage::cloud()->delete($path);
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }
    }
}
