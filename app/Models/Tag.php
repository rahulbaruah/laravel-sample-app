<?php
declare(strict_types=1);

namespace App\Models;

use App\Models\Product\Product;
use App\Models\ProductCategory\ProductCategory;
use App\Models\Shop\Shop;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    /**
     * Get all of the product_categories that are assigned this tag.
     */
    public function productCategories(): MorphToMany
    {
        return $this->morphedByMany(ProductCategory::class, 'taggable');
    }

    public function shops(): MorphToMany
    {
        return $this->morphedByMany(Shop::class, 'taggable');
    }

    public function products(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'taggable');
    }
}
