<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ["id"];

    public function subcategories()
    {
        return $this->hasMany(Subcategory::class, 'category_id')->orderBy('priority', 'asc');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
    public function activeProducts()
    {
        return $this->hasMany(Product::class, 'category_id')
            ->where('status', 'active');
    }
}