<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Product extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = ["id"];

    protected $casts = [
        'key_ingredients' => 'array',
        'benefits' => 'array',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function meta()
    {
        return $this->hasOne(ProductMeta::class, 'product_id');
    }

    public function galleries()
    {
        return $this->hasMany(ProductGallery::class);
    }
    public function variations()
    {
        return $this->hasMany(ProductVariation::class, 'product_id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetails::class, 'product_id');
    }

    public function scopeWithReviewCount(Builder $query): Builder
    {
        $driver = $query->getQuery()->getConnection()->getDriverName();

        $containsProductId = match ($driver) {
            'mysql' => 'JSON_CONTAINS(reviews.product_id, CAST(products.id AS CHAR))',
            'pgsql' => 'reviews.product_id::jsonb @> jsonb_build_array(products.id)',
            'sqlite' => 'EXISTS (SELECT 1 FROM json_each(reviews.product_id) WHERE json_each.value = products.id)',
            'sqlsrv' => 'EXISTS (SELECT 1 FROM OPENJSON(reviews.product_id) WHERE [value] = products.id)',
            default => throw new \LogicException("Review product counts are not supported for the [{$driver}] database driver."),
        };

        $reviewCount = Review::query()
            ->selectRaw('COUNT(*)')
            ->where('reviews.status', 1)
            ->whereRaw($containsProductId);

        return $query->addSelect(['reviews_count' => $reviewCount]);
    }

    public static function skinTypeGroups()
    {
        $normalizedSkinType = "LOWER(REPLACE(TRIM(skin_type), ' ', '_'))";

        $allSkinCount = static::query()
            ->where('status', 'active')
            ->whereRaw("$normalizedSkinType = 'all_skin'")
            ->count();

        return static::query()
            ->where('status', 'active')
            ->whereNotNull('skin_type')
            ->whereRaw("TRIM(skin_type) <> ''")
            ->whereRaw("$normalizedSkinType <> 'all_skin'")
            ->selectRaw("$normalizedSkinType as slug, MIN(TRIM(skin_type)) as name, COUNT(*) as products_count")
            ->groupByRaw($normalizedSkinType)
            ->orderBy('name')
            ->get()
            ->each(fn ($group) => $group->products_count += $allSkinCount);
    }
}