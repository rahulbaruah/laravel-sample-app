<?php
declare(strict_types=1);

namespace App\Contracts;

interface DefaultRequestInterface
{
    public function authorize(): bool;

    public function rules(): array;

    public function view(): array;

    public function store(): array;

    public function update(): array;

    public function destroy(): array;
}
