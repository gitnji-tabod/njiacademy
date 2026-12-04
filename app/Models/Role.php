<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['role_group_id', 'key', 'name', 'scope', 'description'])]
class Role extends Model
{
    public function group(): BelongsTo
    {
        return $this->belongsTo(RoleGroup::class, 'role_group_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')->withTimestamps();
    }

    public function platformAssignments(): HasMany
    {
        return $this->hasMany(PlatformRoleAssignment::class);
    }

    public function institutionAssignments(): HasMany
    {
        return $this->hasMany(InstitutionRoleAssignment::class);
    }
}
