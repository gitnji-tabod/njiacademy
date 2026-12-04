<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tutor_payout_id', 'provider', 'external_transaction_id', 'amount',
    'currency', 'status', 'provider_data', 'processed_at',
])]
class PayoutTransaction extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'provider_data' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    public function payout(): BelongsTo
    {
        return $this->belongsTo(TutorPayout::class, 'tutor_payout_id');
    }
}
