<?php

declare(strict_types=1);

namespace App\Http\Requests\ProductCategory;

use App\Contracts\DefaultRequestInterface;
use Illuminate\Foundation\Http\FormRequest;

class ProductCategoryRequest extends FormRequest implements DefaultRequestInterface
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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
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
            'name' => 'required',
            'description' => 'required',
            'parent_id' => 'nullable|numeric',
            'google_product_category_id' => 'nullable',
            'google_feeds_available' => 'nullable',
            'google_product_category_text' => 'nullable',
            'homepage_automation_flag' => 'nullable',
            'tags' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Get the validation rules that apply to the put/patch request.
     */
    public function update(): array
    {
        return [
            'name' => 'required',
            'description' => 'required',
            'parent_id' => 'nullable|numeric',
            'google_product_category_id' => 'nullable',
            'google_feeds_available' => 'nullable',
            'google_product_category_text' => 'nullable',
            'homepage_automation_flag' => 'nullable',
            'tags' => 'nullable|string',
            'is_active' => 'nullable|boolean',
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
