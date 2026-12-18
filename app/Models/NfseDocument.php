<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id',
    'document_id',
    'access_key',
    'series',
    'verification_code',
    'competence_date',
    'service_code',
    'service_description',
    'iss_rate',
    'iss_amount',
])]
class NfseDocument extends Model
{
    protected function casts(): array
    {
        return [
            'competence_date' => 'date',
            'iss_rate' => 'decimal:4',
            'iss_amount' => 'decimal:2',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
