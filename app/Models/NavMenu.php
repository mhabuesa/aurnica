<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavMenu extends Model
{
    protected $guarded = ["id"];

    public function navProducts()
    {
        return $this->hasMany(NavProduct::class, 'navMenu_id', 'id');
    }
}