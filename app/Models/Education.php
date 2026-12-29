<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $fillable = ['profile_id', 'level', 'institution', 'period', 'sort_order'];
}
