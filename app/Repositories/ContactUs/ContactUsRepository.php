<?php

declare(strict_types=1);

namespace App\Repositories\ContactUs;

use App\Contracts\ContactUs\ContactUsRepositoryInterface;
use App\Models\ContactUsMessage;
use App\Search\SearchFilterClass;

class ContactUsRepository implements ContactUsRepositoryInterface
{
    const PER_PAGE = 10;

    private $model;

    public function __construct(ContactUsMessage $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $query = $this->model::query()
            ->latest();

        return SearchFilterClass::apply('ContactUs', $query, self::PER_PAGE);
    }

    public function store(object $dto) {}

    public function view(int $id)
    {
        return $this->model::findOrFail($id);
    }

    public function update(object $dto, int $id) {}

    public function destroy(int $id): bool
    {
        $this->model::whereId($id)->delete();

        return true;
    }
}
