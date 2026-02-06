<?php
declare(strict_types=1);

namespace App\Contracts;

interface DefaultRepositoryInterface
{
    public function index();

    public function store(object $dto);

    public function view(int $id);

    public function update(object $dto, int $id);

    public function destroy(int $id): bool;
}
