<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Contracts\DefaultRequestInterface;
use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest implements DefaultRequestInterface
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
            'name' => 'required|unique:roles,name',
            'permissions' => 'nullable|array',
        ];
    }

    /**
     * Get the validation rules that apply to the put/patch request.
     */
    public function update(): array
    {
        // $this->route('my_model')

        return [
            'name' => 'required|unique:roles,name,'.$this->route('role'),
            'permissions' => 'nullable|array',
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
