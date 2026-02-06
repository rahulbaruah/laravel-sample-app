<?php

declare(strict_types=1);

namespace App\DTO\Order;

class OrderShippingAddressDTO
{
    // public readonly ?int $id;

    // public readonly int $order_id;

    public readonly ?bool $ship_bill_diff;

    public readonly string $shipping_name;

    public readonly string $shipping_address_line_1;

    public readonly string $shipping_address_line_2;

    public readonly ?string $shipping_landmark;

    public readonly string $shipping_phone;

    public readonly ?string $shipping_phone_alt;

    public readonly string $shipping_state;

    public readonly string $shipping_city;

    public readonly int $shipping_pin_code;

    public readonly string $shipping_country;

    public readonly string $billing_name;

    public readonly string $billing_address_line_1;

    public readonly ?string $billing_address_line_2;

    public readonly string $billing_phone;

    public readonly string $billing_state;

    public readonly string $billing_city;

    public readonly int $billing_pin_code;

    public readonly string $billing_country;

    public readonly ?string $company_name;

    public readonly ?string $gst_no;

    public function __construct(array $data)
    {
        // $this->id = isset($data['id']) ? (int) $data['id'] : null;
        // $this->order_id = isset($data['order_id']) ? (int) $data['order_id'] : null;
        $this->ship_bill_diff = $data['ship_bill_diff'] ? true : false;
        $this->shipping_name = $data['shipping_name'];
        $this->shipping_address_line_1 = $data['shipping_address_line_1'];
        $this->shipping_address_line_2 = $data['shipping_address_line_2'] ?? '';
        $this->shipping_landmark = $data['shipping_landmark'] ?? '';
        $this->shipping_phone = $data['shipping_phone'];
        $this->shipping_phone_alt = $data['shipping_phone_alt'] ?? '';
        $this->shipping_state = $data['shipping_state'];
        $this->shipping_city = $data['shipping_city'];
        $this->shipping_pin_code = $data['shipping_pin_code'];
        $this->shipping_country = $data['shipping_country'];
        $this->billing_name = $data['billing_name'];
        $this->billing_address_line_1 = $data['billing_address_line_1'];
        $this->billing_address_line_2 = $data['billing_address_line_2'] ?? '';
        $this->billing_phone = $data['billing_phone'];
        $this->billing_state = $data['billing_state'];
        $this->billing_city = $data['billing_city'];
        $this->billing_pin_code = (int) $data['billing_pin_code'];
        $this->billing_country = $data['billing_country'];
        $this->company_name = $data['company_name'] ?? '';
        $this->gst_no = $data['gst_no'] ?? '';
    }

    public function toArray(): array
    {
        $data = [
            // 'id' => $this->id,
            // 'order_id' => $this->order_id,
            'ship_bill_diff' => $this->ship_bill_diff,
            'shipping_name' => $this->shipping_name,
            'shipping_address_line_1' => $this->shipping_address_line_1,
            'shipping_address_line_2' => $this->shipping_address_line_2,
            'shipping_landmark' => $this->shipping_landmark,
            'shipping_phone' => $this->shipping_phone,
            'shipping_phone_alt' => $this->shipping_phone_alt,
            'shipping_state' => $this->shipping_state,
            'shipping_city' => $this->shipping_city,
            'shipping_pin_code' => $this->shipping_pin_code,
            'shipping_country' => $this->shipping_country,
            'billing_name' => $this->billing_name,
            'billing_address_line_1' => $this->billing_address_line_1,
            'billing_address_line_2' => $this->billing_address_line_2,
            'billing_phone' => $this->billing_phone,
            'billing_state' => $this->billing_state,
            'billing_city' => $this->billing_city,
            'billing_pin_code' => $this->billing_pin_code,
            'billing_country' => $this->billing_country,
            'company_name' => $this->company_name,
            'gst_no' => $this->gst_no,
        ];

        /* if ($this->id === null) {
            unset($data['id']);
        } */

        return $data;
    }
}
