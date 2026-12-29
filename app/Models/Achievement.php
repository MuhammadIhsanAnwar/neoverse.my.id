<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['profile_id', 'title', 'issuer', 'period', 'sort_order'];
}
