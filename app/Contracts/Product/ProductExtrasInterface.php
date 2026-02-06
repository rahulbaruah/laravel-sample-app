<?php

declare(strict_types=1);

namespace App\Contracts\Product;

interface ProductExtrasInterface
{
    public function view(int $productId);

    public function update(object|array $dto, int $productId);
}
