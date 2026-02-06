<?php
declare(strict_types=1);

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductBulkActionRequest extends FormRequest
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
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['required', 'numeric', 'integer'],
            'product_categories' => ['nullable', 'array'],
            'product_categories.*' => ['nullable', 'numeric', 'integer'],
            'b2c_b2b_flag' => ['nullable', 'boolean'],
            'is_b2c_available' => ['nullable', 'boolean'],
            'is_b2b_available' => ['nullable', 'boolean'],
            'hsn_tax_flag' => ['nullable', 'boolean'],
            'hsn' => ['nullable', 'numeric'],
            'tax_percent' => ['nullable', 'numeric'],
            'active_inactive_flag' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'tags_flag' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'string'],
        ];
    }
}
