<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id',
    'reconciliation_id',
    'reconciliation_item_id',
    'rule_code',
    'type',
    'severity',
    'status',
    'description',
    'expected_value',
    'actual_value',
    'resolution_notes',
    'resolved_by_user_id',
    'resolved_at',
])]
class ReconciliationDiscrepancy extends Model
{
    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function reconciliation(): BelongsTo
    {
        return $this->belongsTo(Reconciliation::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(
            ReconciliationItem::class,
            'reconciliation_item_id'
        );
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_user_id');
    }
}