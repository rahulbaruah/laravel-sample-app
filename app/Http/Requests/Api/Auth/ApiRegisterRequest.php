<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\Auth;

use App\Rules\TempEmail;
use Illuminate\Foundation\Http\FormRequest;

class ApiRegisterRequest extends FormRequest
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
        // email, phone - exists checked in controller
        return [
            'name' => ['required'],
            'email' => ['required', 'string', 'email', 'unique:users,email', 'max:255', new TempEmail],
            'phone' => ['required', 'string', 'unique:users,phone'],
            'phone_country_data' => ['nullable', 'string'],
            'password' => ['required', 'min:8'],
            'gender' => ['required', 'in:male,female,other'],
            // 'token' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'email.unique' => __('Email already exist. Please try to login or use a different email.'),
            'phone.unique' => __('Phone number already exist. Please try to login or use a different phone number.'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => $this->phone ? cleanPhone($this->phone) : null,
        ]);
    }
}
