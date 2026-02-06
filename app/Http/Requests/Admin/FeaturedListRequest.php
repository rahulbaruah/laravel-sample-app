<?php
declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\FeaturedListPageTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

use function is_array;

class FeaturedListRequest extends FormRequest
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
            'title' => ['required'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['required', 'numeric', 'integer'],
            'view_more_link' => ['nullable'],
            'page_type' => [
                'required',
                new Enum(FeaturedListPageTypeEnum::class),
            ],
            'page_type_id' => ['nullable', 'numeric', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Convert to array if not already an array
        if (! is_array($this->product_ids)) {
            $this->merge([
                'product_ids' => [$this->product_ids],
            ]);
        }
    }
}
