<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\Product;

use App\DTO\Product\ProductB2bMessageDTO;
use App\Models\Product\ProductB2bMessage;

class ApiProductB2bMessageRepository
{
    private $model;

    public function __construct(ProductB2bMessage $model)
    {
        $this->model = $model;
    }

    public function store($productB2bMessageDto)
    {
        if ($productB2bMessageDto instanceof ProductB2bMessageDTO) {
            $productB2bMessage = $this->model::create($productB2bMessageDto->toArray());

            return $productB2bMessage;
        }
    }
}
