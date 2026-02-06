<?php

declare(strict_types=1);

namespace App\DTO\Order;

class OrderDTO
{
    public readonly ?int $id;

    public readonly string $payment_status;

    public readonly string $order_status;

    public readonly float $base_amount;

    public readonly float $discount_amount;

    public readonly float $gst_amount;

    public readonly float $total_amount;

    public readonly ?float $balance;

    public readonly ?float $shipping_amount;

    public readonly string $payment_mode;

    public readonly ?string $private_notes;

    public readonly ?string $currency;

    public readonly ?float $exchange_rate;

    public readonly ?string $payment_gateway_response;

    public readonly int $user_id;

    public readonly ?string $meta_data;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->payment_status = $data['payment_status'];
        $this->order_status = $data['order_status'];
        $this->base_amount = $data['base_amount'];
        $this->discount_amount = $data['discount_amount'];
        $this->gst_amount = $data['gst_amount'];
        $this->total_amount = $data['total_amount'];
        $this->balance = $data['balance'] ?? null;
        $this->shipping_amount = $data['shipping_amount'] ?? null;
        $this->payment_mode = $data['payment_mode'];
        $this->private_notes = $data['private_notes'] ?? null;
        $this->currency = $data['currency'] ?? null;
        $this->exchange_rate = $data['exchange_rate'] ?? null;
        $this->payment_gateway_response = $data['payment_gateway_response'] ?? null;
        $this->user_id = $data['user_id'];
        $this->meta_data = $data['meta_data'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'payment_status' => $this->payment_status,
            'order_status' => $this->order_status,
            'base_amount' => $this->base_amount,
            'discount_amount' => $this->discount_amount,
            'gst_amount' => $this->gst_amount,
            'total_amount' => $this->total_amount,
            'balance' => $this->balance,
            'shipping_amount' => $this->shipping_amount,
            'payment_mode' => $this->payment_mode,
            'private_notes' => $this->private_notes,
            'currency' => $this->currency,
            'exchange_rate' => $this->exchange_rate,
            'payment_gateway_response' => $this->payment_gateway_response,
            'user_id' => $this->user_id,
            'meta_data' => $this->meta_data,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
