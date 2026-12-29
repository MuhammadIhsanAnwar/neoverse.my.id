<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'profile_id', 'email', 'phone', 'website', 'whatsapp', 'linkedin', 'github',
        'instagram', 'facebook', 'youtube', 'address', 'city', 'twitter', 'tiktok',
    ];
}
