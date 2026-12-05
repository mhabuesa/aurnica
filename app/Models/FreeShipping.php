<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreeShipping extends Model
{
    protected $guarded = ["id"];

    protected $casts = [
        'expire_date' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}