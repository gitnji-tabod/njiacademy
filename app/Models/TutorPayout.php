<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tutor_id', 'tutor_contract_id', 'approved_by', 'currency', 'amount',
    'period_starts_on', 'period_ends_on', 'status', 'paid_at',
])]
class TutorPayout extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'period_starts_on' => 'date',
            'period_ends_on' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(TutorContract::class, 'tutor_contract_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PayoutTransaction::class);
    }
}
