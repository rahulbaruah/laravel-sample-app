<?php

declare(strict_types=1);

namespace App\DTO;

class PermissionDTO
{
    public readonly ?int $id;

    public readonly string $name;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'];
    }

    /* public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['name'],
        );
    } */

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'guard_name' => 'web',
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
