<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Contracts\DefaultRequestInterface;
use App\Enums\Product\DiscountTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class ProductB2cPriceRequest extends FormRequest implements DefaultRequestInterface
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
            'price' => 'required',
            'quantity' => 'nullable',
            'discount_type' => [
                'nullable',
                new Enum(DiscountTypeEnum::class),
            ],
            'discount_percent' => [
                'nullable',
                Rule::requiredIf(
                    fn () => ($this->input('discount_type') === DiscountTypeEnum::PERCENTAGE_DISCOUNT->value)
                ),
            ],
            'discount_flat' => [
                'nullable',
                Rule::requiredIf(
                    fn () => ($this->input('discount_type') === DiscountTypeEnum::FLAT_DISCOUNT->value)
                ),
            ],
            'offer_valid_from' => [
                'nullable',
                Rule::requiredIf(
                    fn () => (($this->input('discount_type') !== null) && ! $this->input('has_no_expiry'))
                ),
            ],
            'offer_valid_to' => [
                'nullable',
                'after:offer_valid_from',
                Rule::requiredIf(
                    fn () => (($this->input('discount_type') !== null) && ! $this->input('has_no_expiry'))
                ),
            ],
            'has_no_expiry' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function destroy(): array
    {
        return [];
    }
}
