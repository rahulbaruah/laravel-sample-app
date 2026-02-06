<?php
declare(strict_types=1);

namespace App\Http\Requests\Api\Auth;

use App\Rules\TempEmail;
use Illuminate\Foundation\Http\FormRequest;

class ApiEmailVerifyPinRequest extends FormRequest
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
            'email' => ['required', 'string', 'email', 'max:255', new TempEmail],
            'pin' => ['required'],
        ];
    }
}
