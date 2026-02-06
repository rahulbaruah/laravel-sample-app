<?php
declare(strict_types=1);

namespace App\Enums\Product;

enum MediaTypeEnum: string
{
    case IMAGE = 'image';
    case VIDEO = 'video';
}
