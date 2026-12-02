<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSettingModel extends Model
{
    protected $guarded = ["id"];

    protected $casts = [
        'whatsapp' => 'string',
    ];
}