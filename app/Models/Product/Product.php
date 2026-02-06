<?php
declare(strict_types=1);

namespace App\Models\Product;

use App\Models\FeaturedList;
use App\Models\ProductCategory\ProductCategory;
use App\Models\SimilarProduct;
use App\Models\User;
use App\Traits\HasTags;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use HasFactory;
    use HasTags;
    use Searchable;

    // protected $guarded = ['is_approved'];

    protected $appends = ['path'];

    /* protected $with = [
        'tags',
        'productB2cOffer',
        'productMedia',
        'activeProductMedia',
        'productB2cPrice',
        'activeProductB2cOffer',
        'productCategories',
        'productStock',
        'productTerm',
    ]; */

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        $this->loadMissing(['tags', 'productCategories']);

        // All model attributes are made searchable
        // $array = $this->toArray();

        // Then we add some additional fields
        // $array['organization_id'] = $this->company->organization->id;
        // $array['company_name'] = $this->company->name;
        // $array['company_url'] = $this->company->url;

        // return $array;

        return [
            'id' => (string) $this->id,
            'product_id' => (string) $this->id,
            'product_name' => (string) $this->product_name,
            'tags' => (string) implode(',', $this->getTagNames()),
            'product_categories' => (string) implode(',', $this->productCategories->pluck('name')->toArray()),
            'created_at' => $this->created_at->timestamp,
        ];
    }

    protected function makeAllSearchableUsing(Builder $query): Builder
    {
        return $query->with(['tags', 'productCategories']);
    }

    /**
     * Determine if the model should be searchable.
     */
    public function shouldBeSearchable(): bool
    {
        return (bool) $this->is_active;
    }

    public function productB2cPrice(): HasOne
    {
        return $this->hasOne(ProductB2cPrice::class);
    }

    public function productB2cOffer(): HasOne
    {
        return $this->hasOne(ProductB2cOffer::class);
    }

    public function activeProductB2cOffer(): HasOne
    {
        return $this->hasOne(ProductB2cOffer::class)
            ->active();
    }

    public function productB2bPrice(): HasMany
    {
        return $this->hasMany(ProductB2bPrice::class);
    }

    public function productTerm(): HasOne
    {
        return $this->hasOne(ProductTerm::class);
    }

    public function productStock(): HasOne
    {
        return $this->hasOne(ProductStock::class);
    }

    public function productSpecifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class);
    }

    public function productShippingCost(): HasOne
    {
        return $this->hasOne(ProductShippingCost::class);
    }

    public function productMedia(): HasMany
    {
        return $this->HasMany(ProductMedia::class);
    }

    public function activeProductMedia(): HasMany
    {
        return $this->HasMany(ProductMedia::class)
            ->active();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function productCategories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class);
    }

    /* protected function productCategoriesSelected(): Attribute|null
    {
        return Attribute::make(
            get: function () {
                $product_categories = $this->productCategories()?->pluck(
                    'product_categories.name',
                    'product_categories.id'
                );

                $array = [];
                foreach ($product_categories as $id=>$name) {
                    $array[] = [
                        'value' => $id,
                        'label' => $name,
                    ];
                }

                return $array;
            }
        );
    } */

    protected function scopeActive(Builder $query): void
    {
        $query->where('is_active', 1);
    }

    protected function scopeApproved(Builder $query): void
    {
        $query->where('is_approved', 1);
    }

    protected function path(): Attribute
    {
        return new Attribute(
            get: fn () => $this->slug.'/'.$this->id,
        );
    }

    protected function featuredLists(): Attribute
    {
        return new Attribute(
            // FeaturedList::where('product_ids', 'LIKE', '%\"'.$this->id.'\"%')->get(),
            get: fn () => FeaturedList::whereJsonContains('product_ids', (string) $this->id)->get(),
        );
    }

    protected function isSimilarProductsAvailable(): Attribute
    {
        return new Attribute(
            get: fn () => SimilarProduct::where('product_id', $this->id)->exists(),
        );
    }
}
