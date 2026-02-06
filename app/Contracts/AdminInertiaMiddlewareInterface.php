<?php
declare(strict_types=1);

namespace App\Contracts;

interface AdminInertiaMiddlewareInterface
{
    public function getAuthorizations(): array;

    public function getToasts(): array;
}
