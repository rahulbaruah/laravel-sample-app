<?php

declare(strict_types=1);

namespace App\DTO\Order;

class OrderItemDTO
{
    public readonly ?int $id;

    public readonly ?int $order_id;

    public readonly int $product_id;

    public readonly string $product_name;

    public readonly int $quantity;

    public readonly string $quantity_unit;

    public readonly ?string $variation_text;

    public readonly ?string $shipping_return_terms;

    public readonly ?string $handling_care_instructions;

    public readonly ?string $sku;

    public readonly string $details;

    public readonly float $weight;

    public readonly string $weight_unit;

    public readonly float $length;

    public readonly float $breadth;

    public readonly ?float $height;

    public readonly string $dimension_unit;

    public readonly int $shop_id;

    public readonly int $hsn;

    public readonly float $tax_percent;

    public readonly float $unit_base_price;

    public readonly float $discount_amount;

    public readonly float $gst_amount;

    public readonly float $price;

    public readonly float $final_price;

    public readonly float $final_price_with_shipping;

    public readonly float $shipping_amount;

    public readonly ?float $shipping_base_amount;

    public readonly ?float $shipping_gst_amount;

    public readonly ?string $payment_status;

    public readonly ?string $private_notes;

    public readonly ?string $courier_name;

    public readonly ?string $tracking_id;

    public readonly ?string $shipping_url;

    public readonly ?string $shipping_notes;

    public readonly ?string $delivery_status;

    public readonly ?string $est_delivery_dt;

    public readonly ?string $delivered_at;

    public readonly ?string $customer_instructions;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->order_id = $data['order_id'] ?? null;
        $this->product_id = $data['product_id'];
        $this->product_name = $data['product_name'];
        $this->quantity = (int) $data['quantity'];
        $this->quantity_unit = $data['quantity_unit'];
        $this->variation_text = $data['variation_text'] ?? null;
        $this->shipping_return_terms = $data['shipping_return_terms'] ?? null;
        $this->handling_care_instructions = $data['handling_care_instructions'] ?? null;
        $this->sku = $data['sku'] ?? null;
        $this->details = $data['details'];
        $this->weight = (float) $data['weight'];
        $this->weight_unit = $data['weight_unit'];
        $this->length = (float) $data['length'];
        $this->breadth = (float) $data['breadth'];
        $this->height = isset($data['height']) ? (float) $data['height'] : null;
        $this->dimension_unit = $data['dimension_unit'];
        $this->shop_id = (int) $data['shop_id'];
        $this->hsn = (int) $data['hsn'];
        $this->tax_percent = (float) $data['tax_percent'];
        $this->unit_base_price = (float) $data['unit_base_price'];
        $this->discount_amount = (float) $data['discount_amount'];
        $this->gst_amount = (float) $data['gst_amount'];
        $this->price = (float) $data['price'];
        $this->final_price = (float) $data['final_price'];
        $this->final_price_with_shipping = (float) $data['final_price_with_shipping'];
        $this->shipping_amount = (float) $data['shipping_amount'];
        $this->shipping_base_amount = isset($data['shipping_base_amount']) ? (float) $data['shipping_base_amount'] : null;
        $this->shipping_gst_amount = isset($data['shipping_gst_amount']) ? (float) $data['shipping_gst_amount'] : null;
        $this->payment_status = $data['payment_status'] ?? null;
        $this->private_notes = $data['private_notes'] ?? null;
        $this->courier_name = $data['courier_name'] ?? null;
        $this->tracking_id = $data['tracking_id'] ?? null;
        $this->shipping_url = $data['shipping_url'] ?? null;
        $this->shipping_notes = $data['shipping_notes'] ?? null;
        $this->delivery_status = $data['delivery_status'] ?? null;
        $this->est_delivery_dt = $data['est_delivery_dt'] ?? null;
        $this->delivered_at = $data['delivered_at'] ?? null;
        $this->customer_instructions = $data['customer_instructions'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'order_id' => $this->order_id ?? null,
            'product_id' => $this->product_id,
            'product_name' => $this->product_name,
            'quantity' => $this->quantity,
            'quantity_unit' => $this->quantity_unit,
            'variation_text' => $this->variation_text,
            'shipping_return_terms' => $this->shipping_return_terms,
            'handling_care_instructions' => $this->handling_care_instructions,
            'sku' => $this->sku,
            'details' => $this->details,
            'weight' => $this->weight,
            'weight_unit' => $this->weight_unit,
            'length' => $this->length,
            'breadth' => $this->breadth,
            'height' => $this->height,
            'dimension_unit' => $this->dimension_unit,
            'shop_id' => $this->shop_id,
            'hsn' => $this->hsn,
            'tax_percent' => $this->tax_percent,
            'unit_base_price' => $this->unit_base_price,
            'discount_amount' => $this->discount_amount,
            'gst_amount' => $this->gst_amount,
            'price' => $this->price,
            'final_price' => $this->final_price,
            'final_price_with_shipping' => $this->final_price_with_shipping,
            'shipping_amount' => $this->shipping_amount,
            'shipping_base_amount' => $this->shipping_base_amount,
            'shipping_gst_amount' => $this->shipping_gst_amount,
            'payment_status' => $this->payment_status,
            'private_notes' => $this->private_notes,
            'courier_name' => $this->courier_name,
            'tracking_id' => $this->tracking_id,
            'shipping_url' => $this->shipping_url,
            'shipping_notes' => $this->shipping_notes,
            'delivery_status' => $this->delivery_status,
            'est_delivery_dt' => $this->est_delivery_dt,
            'delivered_at' => $this->delivered_at,
            'customer_instructions' => $this->customer_instructions,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
