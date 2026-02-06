<?php
declare(strict_types=1);

namespace App\Models\ProductCategory;

use App\Enums\CategoryImageTypeEnum;
use App\Enums\ScreenSizeEnum;
use App\Models\Product\Product;
use App\Traits\HasTags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Scout\Searchable;

class ProductCategory extends Model
{
    use HasFactory;
    use HasTags;
    use Searchable;

    public function toSearchableArray(): array
    {
        $this->loadMissing(['tags']);

        return [
            'id' => (string) $this->id,
            'name' => (string) $this->name,
            'tags' => (string) implode(',', $this->getTagNames()),
            'created_at' => $this->created_at->timestamp,
        ];
    }

    protected function makeAllSearchableUsing(Builder $query): Builder
    {
        return $query->with(['tags']);
    }

    public function shouldBeSearchable(): bool
    {
        return (bool) $this->is_active;
    }

    // protected static function newFactory(): Factory
    // {
    //     return ProductCategoryFactory::new();
    // }

    // Commented for lazy load error @ ApiProductResource productPage()
    // protected $appends = ['parent_category_name', 'path'];

    /* protected $with = ['images', 'tags', 'parent']; */

    public function subcategory(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function activeSubcategory(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->active();
    }

    public function parent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductCategoryImage::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function activeProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->active()
            ->approved();
    }

    /**
     * Retrieves the image associated with a product category.
     *
     * @return ProductCategoryImage|null The image object for the product category or null.
     */
    public function getImage(
        CategoryImageTypeEnum $type,
        ScreenSizeEnum $screenSize = ScreenSizeEnum::Xxl
    ): ?ProductCategoryImage {
        // @phpstan-ignore-next-line
        return $this->images
            ->where('type', $type)
            ->where('screen_size', 'LIKE', $screenSize)
            ->first();
    }

    protected function parentCategoryName(): ?Attribute
    {
        return Attribute::make(
            get: fn () => isset($this->parent_id) ? $this->parent->name : '',
        );
    }

    protected function scopeChild(Builder $query): void
    {
        $query->where('parent_id', '>', 0);
    }

    protected function scopeActive(Builder $query): void
    {
        $query->where('is_active', 1);
    }

    /* public function getParentCategoryNameAttribute()
    {
        return $this->parent->name ?? '';
    } */

    /**
     * Boot the model.
     */
    /*protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $productCategory) {
            $productCategory->slug = $productCategory->createSlug($productCategory->name);
        });

        static::updating(function (self $productCategory) {
            $productCategory->slug = $productCategory->updateSlug($productCategory->name, $productCategory->id);
        });
    }*/

    /*private function createSlug(string $name): string
    {
        $slug = Str::slug($name);

        if (static::whereSlug($slug)->exists()) {
            $slug = static::whereName($name)->latest('id')->first()?->slug;

            $max = 1;
            if (is_numeric($slug[-1])) {
                return preg_replace_callback('/(\d+)$/', function ($matches) {
                    return $matches[1] + 1;
                }, $slug);
            }

            return "{$slug}-{$max}";
        }

        return $slug;
    }

    private function updateSlug(string $name, int $id): string
    {
        $slug = Str::slug($name);

        if (static::where('id', '<>', $id)->whereSlug($slug)->exists()) {
            $slug = static::whereName($name)->latest('id')->first()?->slug;

            $max = 1;
            if (is_numeric($slug[-1])) {
                return preg_replace_callback('/(\d+)$/', function ($matches) {
                    return $matches[1] + 1;
                }, $slug);
            }

            return "{$slug}-{$max}";
        }

        return $slug;
    }*/

    protected function path(): Attribute
    {
        return new Attribute(
            get: fn () => $this->slug.'/'.$this->id,
        );
    }
}
