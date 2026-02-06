<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Contracts\DefaultRequestInterface;
use Illuminate\Foundation\Http\FormRequest;

class ProductApprovalRequest extends FormRequest implements DefaultRequestInterface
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
        return match ($this->method()) {
            'POST' => $this->store(),
            'PUT', 'PATCH' => $this->update(),
            'DELETE' => $this->destroy(),
            default => $this->view()
        };
    }

    public function view(): array
    {
        return [];
    }

    public function store(): array
    {
        return [];
    }

    public function update(): array
    {
        return [
            'is_approved' => 'nullable|boolean',
            'approval_notes' => 'nullable|string',
            'is_available_google_merchant' => 'nullable|boolean',
        ];
    }

    public function destroy(): array
    {
        return [];
    }
}
