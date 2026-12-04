<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'owner_institution_id', 'created_by', 'storage_disk', 'storage_key', 'file_name',
    'original_file_name', 'mime_type', 'byte_size', 'checksum_sha256', 'status',
])]
class ContentAsset extends Model
{
    public function ownerInstitution(): BelongsTo
    {
        return $this->belongsTo(Institution::class, 'owner_institution_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ContentAssetVersion::class)->orderByDesc('version');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }

    public function licences(): HasMany
    {
        return $this->hasMany(ContentLicence::class);
    }
}
