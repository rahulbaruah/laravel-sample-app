<?php
declare(strict_types=1);

namespace App\Rules\Product;

use App\Models\Product\ProductSpecification;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class SpecificationKeyUnique implements DataAwareRule, ValidationRule
{
    /**
     * All of the data under validation.
     *
     * @var array<string, mixed>
     */
    protected $data = [];

    // ...

    /**
     * Set the data under validation.
     *
     * @param  array<string, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $key = (int) str_replace('specification_key.', '', $attribute);
        $id = $this->data['id'][$key];
        $productId = $this->data['product_id'];

        if (ProductSpecification::where('id', '!=', $id)
            ->where('product_id', $productId)
            ->where('specification_key', 'LIKE', $value)
            ->exists()) {
            $fail('The specification '.$value.' already exists.');
        }
    }
}
