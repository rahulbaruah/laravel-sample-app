<?php
declare(strict_types=1);

namespace App\Models;

use App\Models\Product\Product;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimilarProduct extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'similar_product_ids' => 'array',
            'distances' => 'array',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected function similarProducts(): Attribute
    {
        return Attribute::make(
            get: fn () => Product::whereIn('id', $this->similar_product_ids)->with('activeProductMedia')->get(),
        );
    }
}
