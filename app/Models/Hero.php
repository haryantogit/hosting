<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    protected $fillable = [
        'badge_text',
        'title',
        'subtitle',
        'button_text',
        'button_link',
        'background_image',
        'illustration_image',
        'is_active',
    ];
}
