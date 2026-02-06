<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\Checkout;

use App\Enums\PaymentMethodEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CheckoutConfirmRequest extends FormRequest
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
            'payment_method' => [
                'required',
                new Enum(PaymentMethodEnum::class),
            ],
            'timezone' => ['nullable'],
            'user_agent' => ['nullable'],
            'screen_size' => ['nullable'],
        ];
    }
}
