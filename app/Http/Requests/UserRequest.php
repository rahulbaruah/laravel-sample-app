<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Contracts\DefaultRequestInterface;
use App\Rules\TempEmail;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest implements DefaultRequestInterface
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
            'name' => ['required', 'min:3'],
            'email' => ['required', 'string', 'email:rfc', 'unique:users,email', 'max:255', new TempEmail],
            'phone' => ['required', 'min:10', 'unique:users,phone'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['nullable'],
            'gender' => ['required', 'in:male,female,other'],
        ];
    }

    /**
     * Get the validation rules that apply to the put/patch request.
     */
    public function update(): array
    {
        return [
            'name' => ['required', 'min:3'],
            'email' => ['required', 'string', 'email:rfc', 'unique:users,email,'.$this->route('user'), 'max:255', new TempEmail],
            'phone' => ['required', 'min:10', 'unique:users,phone,'.$this->route('user')],
            'password' => ['nullable', 'sometimes', 'min:8', 'confirmed'],
            'role' => ['nullable'],
            'gender' => ['required', 'in:male,female,other'],
            // 'password_confirmation' => ['sometimes', 'required_with:password', 'same:password'],
            // 'username' => ['required', 'unique:users,username,' . $user->id],
        ];
    }

    /**
     * Get the validation rules that apply to the delete request.
     */
    public function destroy(): array
    {
        return [
            'id' => 'required|integer|exists:users,id',
        ];
    }
}
