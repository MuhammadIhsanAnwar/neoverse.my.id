<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Experience extends Model
{
    protected $appends = ['organization'];

    protected $fillable = ['organization_id', 'title', 'period', 'description', 'sort_order'];

    protected $hidden = ['organization_id', 'organizationRecord'];

    public function organizationRecord(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function getOrganizationAttribute(): ?string
    {
        return $this->organizationRecord?->name;
    }
}
