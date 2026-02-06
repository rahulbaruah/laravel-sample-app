<?php

declare(strict_types=1);

namespace App\DTO\Order;

class OrderItemStatusDTO
{
    public readonly ?string $payment_status;

    public readonly ?string $private_notes;

    public readonly ?string $courier_name;

    public readonly ?string $tracking_id;

    public readonly ?string $shipping_url;

    public readonly ?string $shipping_notes;

    public readonly ?string $delivery_status;

    public readonly ?string $est_delivery_dt;

    public readonly ?string $delivered_at;

    public function __construct(array $data)
    {
        $this->payment_status = isset($data['payment_status']) ? $data['payment_status'] : null;
        $this->private_notes = $data['private_notes'] ?? null;
        $this->courier_name = $data['courier_name'] ?? null;
        $this->tracking_id = $data['tracking_id'] ?? null;
        $this->shipping_url = $data['shipping_url'] ?? null;
        $this->shipping_notes = $data['shipping_notes'] ?? null;
        $this->delivery_status = $data['delivery_status'] ?? null;
        $this->est_delivery_dt = $data['est_delivery_dt'] ?? null;
        $this->delivered_at = $data['delivered_at'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'payment_status' => $this->payment_status,
            'private_notes' => $this->private_notes,
            'courier_name' => $this->courier_name,
            'tracking_id' => $this->tracking_id,
            'shipping_url' => $this->shipping_url,
            'shipping_notes' => $this->shipping_notes,
            'delivery_status' => $this->delivery_status,
            'est_delivery_dt' => $this->est_delivery_dt,
            'delivered_at' => $this->delivered_at,
        ];

        if ($this->payment_status === null) {
            unset($data['payment_status']);
        }

        return $data;
    }
}
