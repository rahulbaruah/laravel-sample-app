<?php

declare(strict_types=1);

namespace App\DTO\Product;

class ProductB2bMessageDTO
{
    public readonly ?int $id;

    public readonly ?int $user_id;

    public readonly int $product_id;

    public readonly string $name;

    public readonly string $email;

    public readonly string $phone;

    public readonly float $quantity_req;

    public readonly string $unit;

    public readonly string $delivery_address;

    public readonly ?string $message;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->user_id = isset($data['user_id']) ? (int) $data['user_id'] : null;
        $this->product_id = (int) $data['product_id'];
        $this->name = $data['name'];
        $this->email = $data['email'];
        $this->phone = $data['phone'];
        $this->quantity_req = (float) $data['quantity_req'];
        $this->unit = $data['unit'];
        $this->delivery_address = $data['delivery_address'];
        $this->message = isset($data['message']) ? $data['message'] : null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'product_id' => $this->product_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'quantity_req' => $this->quantity_req,
            'unit' => $this->unit,
            'delivery_address' => $this->delivery_address,
            'message' => $this->message,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
