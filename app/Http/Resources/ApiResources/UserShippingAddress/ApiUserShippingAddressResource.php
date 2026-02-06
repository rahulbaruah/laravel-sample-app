<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\UserShippingAddress;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiUserShippingAddressResource extends JsonResource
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
            'ship_bill_diff' => $this->ship_bill_diff,
            'default' => $this->default ?? '',
        ];
    }
}
