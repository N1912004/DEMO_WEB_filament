<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShowcaseItem extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar_url',
        'status',
        'role',
        'bio',
        'body_markdown',
        'color_hex',
        'is_approved',
        'category',
        'rating',
        'budget',
        'price',
        'registered_date',
        'metadata',
        'tags',
        'repeater_data',
        'builder_data',
        'sort_order',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'registered_date' => 'date',
        'metadata' => 'array',
        'tags' => 'array',
        'repeater_data' => 'array',
        'builder_data' => 'array',
    ];
}
