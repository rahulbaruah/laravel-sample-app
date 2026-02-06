<?php

declare(strict_types=1);

namespace App\Http\Requests\Order;

use App\Enums\DeliveryStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class OrderItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'private_notes' => ['nullable'],
            'courier_name' => ['nullable'],
            'tracking_id' => ['nullable'],
            'shipping_url' => ['nullable'],
            'shipping_notes' => ['nullable'],
            'delivery_status' => ['nullable', new Enum(DeliveryStatusEnum::class)],
            'est_delivery_dt' => ['nullable'],
            'delivered_at' => ['nullable'],
        ];
    }
}
