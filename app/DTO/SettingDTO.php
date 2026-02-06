<?php

declare(strict_types=1);

namespace App\DTO;

class SettingDTO
{
    public readonly ?int $id;

    public readonly string $key;

    public readonly ?string $value;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->key = $data['key'];
        $this->value = $data['value'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'key' => $this->key,
            'value' => $this->value,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
