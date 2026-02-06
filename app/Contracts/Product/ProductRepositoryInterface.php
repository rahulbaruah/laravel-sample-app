<?php

declare(strict_types=1);

namespace App\Contracts\Product;

use App\Contracts\DefaultRepositoryInterface;

interface ProductRepositoryInterface extends DefaultRepositoryInterface
{
    public function getAllShops();

    public function getAllTags();

    public function getAllCategories();

    public function storeWithoutSearchSync(object $productDto);
}
