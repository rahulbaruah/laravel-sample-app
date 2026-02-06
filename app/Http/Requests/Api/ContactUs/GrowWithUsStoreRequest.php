<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\ContactUs;

use Illuminate\Foundation\Http\FormRequest;

class GrowWithUsStoreRequest extends FormRequest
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
            'name' => ['required'],
            'email' => ['required', 'email'],
            'phone' => ['required'],
            'business_details' => ['required'],
            'business_address' => ['required'],
            'website' => ['nullable'],
            'services' => ['nullable', 'array'],
            'services.*' => ['nullable', 'string'],
        ];
    }
}
