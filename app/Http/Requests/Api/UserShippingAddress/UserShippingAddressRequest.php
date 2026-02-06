<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\UserShippingAddress;

use Illuminate\Foundation\Http\FormRequest;

class UserShippingAddressRequest extends FormRequest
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
            // 'user_id' => 'nullable',
            'ship_bill_diff' => ['nullable'],
            'shipping_name' => ['required'],
            'shipping_address_line_1' => ['required'],
            'shipping_address_line_2' => ['nullable'],
            'shipping_landmark' => ['nullable'],
            'shipping_phone' => ['required'],
            'shipping_phone_alt' => ['nullable'],
            'shipping_state' => ['required'],
            'shipping_city' => ['required'],
            'shipping_pin_code' => ['required'],
            'shipping_country' => ['required'],
            'billing_name' => ['required_if_accepted:ship_bill_diff'],
            'billing_address_line_1' => ['required_if_accepted:ship_bill_diff'],
            'billing_address_line_2' => ['nullable'],
            'billing_phone' => ['nullable'],
            'billing_state' => ['required_if_accepted:ship_bill_diff'],
            'billing_city' => ['required_if_accepted:ship_bill_diff'],
            'billing_pin_code' => ['required_if_accepted:ship_bill_diff'],
            'billing_country' => ['required_if_accepted:ship_bill_diff'],
            'company_name' => ['nullable'],
            'gst_no' => ['required_with:company_name'],
            'default' => ['nullable'],
        ];
    }
}
