<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'label_vi',
        'label_en',
        'icon',
        'url',
        'group',
        'sort',
        'is_active',
        'permission',
    ];
}
