<?php
declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use function is_array;

class SimilarProductsRequest extends FormRequest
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
        return [];
    }

    /**
     * Get the validation rules that apply to the post request.
     */
    public function store(): array
    {
        return [
            'product_id' => [
                'required',
                'numeric',
                'integer',
                Rule::unique('similar_products', 'product_id'),
            ],
            // product_ids == similar_products_ids in DB
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|numeric|integer',
            'distances' => 'nullable|array',
            'distances.*' => 'nullable|numeric',
        ];
    }

    /**
     * Get the validation rules that apply to the put/patch request.
     */
    public function update(): array
    {
        // $this->route('my_model')

        return [
            'product_id' => [
                'required',
                'numeric',
                'integer',
                Rule::unique('similar_products', 'product_id')->ignore($this->route('similar_product')),
            ],
            // product_ids == similar_products_ids in DB
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|numeric|integer',
            'distances' => 'nullable|array',
            'distances.*' => 'nullable|numeric',
        ];
    }

    /**
     * Get the validation rules that apply to the delete request.
     */
    public function destroy(): array
    {
        return [];
    }

    protected function prepareForValidation(): void
    {
        // Convert to array if not already an array
        if (! is_array($this->similar_product_ids)) {
            $this->merge([
                'similar_product_ids' => [$this->similar_product_ids],
            ]);
        }

        if (! is_array($this->distances)) {
            $this->merge([
                'distances' => [$this->distances],
            ]);
        }
    }
}
