<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Account\Order;

use App\Enums\DeliveryStatusEnum;
use App\Enums\PaymentModeEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Resources\Order\OrderShippingAddressResource;
use App\Services\Order\OrderItemAmountService;
use App\Services\Product\ProductMediaHelperService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiOrderItemDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'order_date' => $this->created_at,
            'product_name' => $this->product_name,
            'product_price' => (new OrderItemAmountService($this->resource))->productPrice(),
            'bill_summary' => (new OrderItemAmountService($this->resource))->amountSummary(),
            'path' => $this->product?->path,
            'media' => [
                'main' => (new ProductMediaHelperService)->groupMainOrderItemMediaBySizes($this->orderItemMedia),
            ],
            'quantity' => $this->quantity,
            'quantity_unit' => $this->quantity_unit,
            'variation_text' => $this->variation_text,
            'payment_mode' => PaymentModeEnum::from($this->order->payment_mode),
            'payment_status' => PaymentStatusEnum::from($this->order->payment_status),
            'shipping_details' => new OrderShippingAddressResource($this->orderShippingAddress),
            'private_notes' => $this->private_notes,
            'courier_name' => $this->courier_name,
            'tracking_id' => $this->tracking_id,
            'shipping_url' => $this->shipping_url,
            'shipping_notes' => $this->shipping_notes,
            'delivery_status' => DeliveryStatusEnum::tryFrom($this->delivery_status),
            'est_delivery_dt' => $this->est_delivery_dt,
            'delivered_at' => $this->delivered_at,
        ];
    }
}
