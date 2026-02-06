<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Contracts\DefaultRequestInterface;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest implements DefaultRequestInterface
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

    /**
     * Get the validation rules that apply to the get request.
     */
    public function view(): array
    {
        return [

        ];
    }

    /**
     * Get the validation rules that apply to the post request.
     */
    public function store(): array
    {
        return [
            'product_name' => 'required',
            'product_categories' => 'required|array|min:1',
            'product_categories.*' => 'numeric',
            'sku' => 'nullable|unique:products,sku',
            'details' => 'required',
            'weight' => 'required|numeric',
            'weight_unit' => 'required',
            'length' => 'required|numeric',
            'breadth' => 'required|numeric',
            'height' => 'nullable',
            'dimension_unit' => 'required',
            'private_notes' => 'nullable',
            'shop_id' => 'required|numeric',
            'is_b2c_available' => 'nullable|boolean',
            'is_b2b_available' => 'nullable|boolean',
            'hsn' => 'required|numeric',
            'tax_percent' => 'required|numeric',
            'is_active' => 'nullable|boolean',
            'is_available_google_merchant' => 'nullable|boolean',
            'tags' => 'nullable|string',
        ];
    }

    /**
     * Get the validation rules that apply to the put/patch request.
     */
    public function update(): array
    {
        return [
            'product_name' => 'required',
            'product_categories' => 'required|array|min:1',
            'product_categories.*' => 'numeric',
            'sku' => 'nullable|unique:products,sku,'.$this->route('product'),
            'details' => 'required',
            'weight' => 'required|numeric',
            'weight_unit' => 'required',
            'length' => 'required|numeric',
            'breadth' => 'required|numeric',
            'height' => 'nullable',
            'dimension_unit' => 'required',
            'private_notes' => 'nullable',
            'shop_id' => 'required|numeric',
            'is_b2c_available' => 'nullable|boolean',
            'is_b2b_available' => 'nullable|boolean',
            'hsn' => 'required|numeric',
            'tax_percent' => 'required|numeric',
            'is_active' => 'nullable|boolean',
            'is_available_google_merchant' => 'nullable|boolean',
            'tags' => 'nullable',
        ];
    }

    /**
     * Get the validation rules that apply to the delete request.
     */
    public function destroy(): array
    {
        return [
            'id' => 'required|integer',
        ];
    }
}
