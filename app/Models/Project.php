<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'demo_url', 'github_url', 'image', 'sort_order', 'is_featured',
    ];

    public function techStacks(): HasMany
    {
        return $this->hasMany(ProjectTechStack::class);
    }
}
