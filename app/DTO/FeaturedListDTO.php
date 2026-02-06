<?php

declare(strict_types=1);

namespace App\DTO;

class FeaturedListDTO
{
    public readonly ?int $id;

    public readonly string $title;

    public readonly array $product_ids;

    public readonly ?string $view_more_link;

    public readonly string $page_type;

    public readonly ?int $page_type_id; // Depends upon page_type. Category page_type => category_id

    public readonly ?bool $is_active;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->title = $data['title'];
        $this->product_ids = $data['product_ids'];
        $this->view_more_link = $data['view_more_link'];
        $this->page_type = $data['page_type'];
        $this->page_type_id = isset($data['page_type_id']) ? (int) $data['page_type_id'] : null;
        $this->is_active = isset($data['is_active']) ? (bool) $data['is_active'] : false;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'product_ids' => $this->product_ids,
            'view_more_link' => $this->view_more_link,
            'page_type' => $this->page_type,
            'page_type_id' => $this->page_type_id,
            'is_active' => $this->is_active,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
