<?php
declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Enums\Product\MediaTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ProductVideoRequest extends FormRequest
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
            'product_id' => ['required', 'numeric'],
            'video' => ['required_if:video_exist,false', 'file', 'mimes:mp4', 'max:204800'], // max 200MB
            'alt' => ['required'],
            'type' => [
                'required',
                new Enum(MediaTypeEnum::class),
            ],
            'is_primary' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'position' => ['nullable'],
            'video_poster' => ['nullable', 'file', 'max:102400'], // max 100MB
            'video_exist' => ['nullable', 'boolean'],
        ];
    }
}
