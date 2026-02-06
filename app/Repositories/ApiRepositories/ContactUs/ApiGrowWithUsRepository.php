<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\ContactUs;

use App\DTO\ContactUs\GrowWithUsDTO;
use App\Models\Contact\GrowWithUsMessage;

class ApiGrowWithUsRepository
{
    private $model;

    public function __construct(GrowWithUsMessage $model)
    {
        $this->model = $model;
    }

    public function store($dto)
    {
        if ($dto instanceof GrowWithUsDTO) {
            return $this->model::create($dto->toArray());
        }
    }
}
