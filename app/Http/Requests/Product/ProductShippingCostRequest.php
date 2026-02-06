<?php
declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Contracts\DefaultRequestInterface;
use App\Enums\Product\ShippingCostTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ProductShippingCostRequest extends FormRequest implements DefaultRequestInterface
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return match ($this->method()) {
            'POST' => $this->store(),
            'PUT', 'PATCH' => $this->update(),
            'DELETE' => $this->destroy(),
            default => $this->view()
        };
    }

    public function view(): array
    {
        return [];
    }

    public function store(): array
    {
        return [];
    }

    public function update(): array
    {
        return [
            'product_id' => 'required|numeric',
            'is_available_for_export' => 'nullable|boolean',
            'shipping_cost_type' => [
                'nullable',
                new Enum(ShippingCostTypeEnum::class),
            ],
            'flat_shipping_cost_national' => 'nullable',
            'flat_shipping_cost_international' => 'nullable',
            'shipping_rate_national' => 'nullable',
            'shipping_rate_international' => 'nullable',
            'shipping_rate_unit' => 'nullable',
        ];
    }

    public function destroy(): array
    {
        return [];
    }
}
