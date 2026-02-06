<?php
declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Enums\Product\MediaTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ProductMediaRequest extends FormRequest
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
        return [
            'product_id' => ['required', 'numeric'],
            'image' => ['required_if:image_exist,false', 'file', 'mimes:jpeg,png,jpg,gif,bmp', 'dimensions:min_width=500', 'max:102400'], // max 100MB
            'alt' => ['required'],
            'type' => [
                'required',
                new Enum(MediaTypeEnum::class),
            ],
            'is_primary' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'position' => ['nullable'],
            'image_exist' => ['nullable', 'boolean'],
        ];
    }
}
