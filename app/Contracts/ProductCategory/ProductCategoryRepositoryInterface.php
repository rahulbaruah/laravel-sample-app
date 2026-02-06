<?php

declare(strict_types=1);

namespace App\Contracts\ProductCategory;

use App\Contracts\DefaultRepositoryInterface;

interface ProductCategoryRepositoryInterface extends DefaultRepositoryInterface
{
    public function getAllProductCategories();

    public function getExceptProductCategories(int $id);

    public function getAllTags();
}
