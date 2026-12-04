<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'content_asset_id', 'created_by', 'version', 'storage_key', 'mime_type',
    'byte_size', 'checksum_sha256',
])]
class ContentAssetVersion extends Model
{
    public function asset(): BelongsTo
    {
        return $this->belongsTo(ContentAsset::class, 'content_asset_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function offlineDownloads(): HasMany
    {
        return $this->hasMany(OfflineDownload::class);
    }
}
