<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'content_asset_id', 'owner_institution_id', 'licensee_institution_id',
    'licensee_scope', 'terms', 'starts_at', 'ends_at', 'revoked_at', 'granted_by',
])]
class ContentLicence extends Model
{
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function contentAsset(): BelongsTo
    {
        return $this->belongsTo(ContentAsset::class);
    }

    public function ownerInstitution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'owner_institution_id');
    }

    public function licenseeInstitution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'licensee_institution_id');
    }

    public function grantor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }
}
