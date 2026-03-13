<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeaderSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'phone',
        'address',
        'working_hours',
        'offer_text',
        'quote_link',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'youtube_url',
        'app_name',
        'logo',
        'favicon',
        'instagram_url',
    ];
}
