<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tutor_id', 'created_by', 'reference', 'currency', 'compensation_amount',
    'status', 'starts_on', 'ends_on', 'signed_at',
])]
class TutorContract extends Model
{
    protected function casts(): array
    {
        return [
            'compensation_amount' => 'integer',
            'starts_on' => 'date',
            'ends_on' => 'date',
            'signed_at' => 'datetime',
        ];
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TutorAssignment::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(TutorPayout::class);
    }
}
