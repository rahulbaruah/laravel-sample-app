<?php

declare(strict_types=1);

namespace App\DTO;

class ProductCategoryDTO
{
    public readonly ?int $id;

    public readonly string $name;

    public readonly ?string $slug;

    public readonly string $description;

    public readonly ?int $parent_id;

    public readonly ?int $google_product_category_id;

    public readonly ?string $google_product_category_text;

    public readonly ?bool $google_feeds_available;

    public readonly ?bool $homepage_automation_flag;

    public readonly ?string $private_notes;

    public readonly ?bool $is_active;

    public readonly ?string $tags;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'];
        $this->slug = $data['slug'] ?? null;
        $this->description = $data['description'];
        $this->parent_id = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
        $this->google_product_category_id =
                isset($data['google_product_category_id'])
                ? (int) $data['google_product_category_id']
                : null;
        $this->google_product_category_text =
                isset($data['google_product_category_text'])
                ? $data['google_product_category_text']
                : null;
        $this->google_feeds_available =
                isset($data['google_feeds_available'])
                ? (bool) $data['google_feeds_available']
                : false;
        $this->homepage_automation_flag =
                isset($data['homepage_automation_flag'])
                ? (bool) $data['homepage_automation_flag']
                : false;
        $this->private_notes = isset($data['private_notes'])
                ? $data['private_notes']
                : null;
        $this->is_active = isset($data['is_active']) ? (bool) $data['is_active'] : false;
        $this->tags = $data['tags'] ?? '';
    }

    /* public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['name'],
            $data['slug'] ?? null,
            $data['description'],
            $data['parent_id'] ?? null,
            $data['google_product_category_id'] ?? null,
            $data['google_feeds_available'] ?? false,
            $data['homepage_automation_flag'] ?? false,
            $data['is_active'] ?? false,
            $data['tags'] ?? '',
        );
    } */

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'parent_id' => $this->parent_id,
            'google_product_category_id' => $this->google_product_category_id,
            'google_product_category_text' => $this->google_product_category_text,
            'google_feeds_available' => $this->google_feeds_available,
            'homepage_automation_flag' => $this->homepage_automation_flag,
            'private_notes' => $this->private_notes,
            'is_active' => $this->is_active,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }

    public function getTags(): array
    {
        return explode(',', $this->tags);
    }
}
