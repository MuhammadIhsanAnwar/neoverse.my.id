<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Profile extends Model
{
    protected $fillable = [
        'name', 'job', 'email', 'phone', 'location', 'bio', 'about', 'avatar', 'photo',
    ];

    public function education(): HasMany
    {
        return $this->hasMany(Education::class)->orderBy('sort_order');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('sort_order');
    }

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class)->orderBy('sort_order');
    }

    public function experiences(): HasManyThrough
    {
        return $this->hasManyThrough(Experience::class, Organization::class)
            ->with('organizationRecord')
            ->orderBy('organizations.sort_order')
            ->orderBy('experiences.sort_order');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class)->orderBy('sort_order');
    }

    public function contact(): HasOne
    {
        return $this->hasOne(Contact::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ProfilePhoto::class)->orderBy('sort_order');
    }
}
