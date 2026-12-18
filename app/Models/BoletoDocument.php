<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id',
    'document_id',
    'barcode',
    'digitable_line',
    'beneficiary_name',
    'beneficiary_document',
    'our_number',
    'due_date',
    'discount_amount',
    'interest_amount',
    'fine_amount',
])]
class BoletoDocument extends Model
{
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'discount_amount' => 'decimal:2',
            'interest_amount' => 'decimal:2',
            'fine_amount' => 'decimal:2',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
