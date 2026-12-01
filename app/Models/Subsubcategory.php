<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subsubcategory extends Model
{
    protected $guarded = ["id"];

    public function category()
    {
        return $this->belongsTo(Category::class)->orderBy('priority', 'asc');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class)->orderBy('priority', 'asc');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'subsubcategory_id');
    }
}