<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = ['profile_id', 'name', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Experience::class)->orderBy('sort_order');
    }
}
