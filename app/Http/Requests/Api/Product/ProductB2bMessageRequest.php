<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductB2bMessageRequest extends FormRequest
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
            'name' => ['nullable'],
            'email' => ['nullable'],
            'phone' => ['required'],
            'quantity_req' => ['required'],
            'unit' => ['required'],
            'delivery_address' => ['required'],
            'message' => ['nullable'],
        ];
    }
}
