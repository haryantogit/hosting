<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopupBanner extends Model
{
    protected $fillable = [
        'image',
        'title',
        'link',
        'is_active',
        'display_frequency',
        'display_interval_minutes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
