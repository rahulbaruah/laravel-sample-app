<?php

declare(strict_types=1);

namespace App\DTO;

class RoleDTO
{
    public readonly ?int $id;

    public readonly string $name;

    public readonly array|string $permissions;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'];
        $this->permissions = $data['permissions'] ?? [];
    }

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

    public function getPermissions(): array
    {
        return $this->permissions;
    }
}
