<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['institution_id', 'created_by', 'name', 'slug', 'description', 'status', 'approved_at'])]
class Partnership extends Model
{
    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function programmes(): HasMany
    {
        return $this->hasMany(PartnershipProgramme::class);
    }
}
