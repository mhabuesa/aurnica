<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $guarded = ["id"];

    public function category() {
        return $this->belongsTo(Category::class, 'category_id')->orderBy('priority', 'asc');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'subcategory_id');
    }

    public function subsubcategories()
    {
        return $this->hasMany(Subsubcategory::class, 'subcategory_id')->orderBy('priority', 'asc');
    }
}