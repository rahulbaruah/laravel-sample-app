<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductApprovalDTO
{
    public readonly ?int $id;

    public readonly ?bool $is_approved;

    public readonly ?string $approval_notes;

    public readonly ?bool $is_available_google_merchant;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->is_approved =
                isset($data['is_approved'])
                ? (bool) $data['is_approved']
                : false;
        $this->approval_notes = $data['approval_notes'] ?? null;
        $this->is_available_google_merchant =
                isset($data['is_available_google_merchant'])
                ? (bool) $data['is_available_google_merchant']
                : false;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'is_approved' => $this->is_approved,
            'approval_notes' => $this->approval_notes,
            'is_available_google_merchant' => $this->is_available_google_merchant,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
