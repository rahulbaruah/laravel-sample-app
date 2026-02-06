<?php

declare(strict_types=1);

namespace App\Http\Requests\ProductCategory;

use App\Enums\CategoryImageTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
// use Illuminate\Support\Facades\Validator as Validate;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

class ProductCategoryImageUploadRequest extends FormRequest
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
        return [
            'image' => ['required_if:image_exist,false', 'mimes:jpeg,png,jpg,gif,bmp', 'dimensions:min_width=500'],
            'type' => [
                'required',
                new Enum(CategoryImageTypeEnum::class),
            ],
            'alt' => ['required'],
            'image_exist' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        /* $validator->after(function (Validator $validator) {
            if (request()->hasFile('image')) {
                $validator2 = Validate::make(request()->all(), [
                    'image' => 'image|mimes:jpeg,png,jpg|max:2048',
                ]);

                if ($validator2->fails()) {
                    $errors = $validator2->errors();
                    $validator->errors()->add('image', $errors->messages()['image']);
                }
            }
        }); */
    }
}
