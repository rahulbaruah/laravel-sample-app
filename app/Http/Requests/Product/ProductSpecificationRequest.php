<?php
declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Contracts\DefaultRequestInterface;
use App\Rules\Product\SpecificationKeyUnique;
use Illuminate\Foundation\Http\FormRequest;

use function is_array;

class ProductSpecificationRequest extends FormRequest implements DefaultRequestInterface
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
            'product_id' => 'required|numeric',
            'id' => 'nullable|array',
            'specification_key' => 'required|array',
            'specification_key.*' => [
                'required',
                new SpecificationKeyUnique,
            ],
            'specification_value' => 'required|array',
            'specification_value.*' => [
                'required',
            ],
        ];
    }

    public function destroy(): array
    {
        return [];
    }

    protected function prepareForValidation(): void
    {
        if (! is_array($this->id)) {
            $this->merge([
                'id' => [$this->id],
                'specification_key' => [$this->specification_key],
                'specification_value' => [$this->specification_value],
            ]);
        }
    }
}
