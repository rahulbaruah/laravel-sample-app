<?php
declare(strict_types=1);

namespace App\Models;

use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FeaturedList extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'product_ids' => 'array',
        ];
    }

    protected function scopeActive(Builder $query): void
    {
        $query->where('is_active', 1);
    }

    protected function products(): Attribute
    {
        return Attribute::make(
            get: fn () => Product::whereIn('id', $this->product_ids)->with('activeProductMedia')->get(),
        );
    }

    public function productCategory(): HasOne
    {
        return $this->hasOne(ProductCategory::class, 'id', 'page_type_id');
    }
}
