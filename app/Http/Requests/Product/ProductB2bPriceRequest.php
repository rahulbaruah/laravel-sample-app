<?php
declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Contracts\DefaultRequestInterface;
use Illuminate\Foundation\Http\FormRequest;

use function is_array;

class ProductB2bPriceRequest extends FormRequest implements DefaultRequestInterface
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
            'min_qty_text' => 'required|array',
            'max_qty_text' => 'required|array',
            'bulk_rate_text' => 'required|array',
            'unit' => 'required|array',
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
                'min_qty_text' => [$this->min_qty_text],
                'max_qty_text' => [$this->max_qty_text],
                'bulk_rate_text' => [$this->bulk_rate_text],
                'unit' => [$this->unit],
            ]);
        }
    }
}
