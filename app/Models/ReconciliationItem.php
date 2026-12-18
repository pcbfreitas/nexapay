<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'company_id',
    'reconciliation_id',
    'reconciliation_group_id',
    'purchase_order_id',
    'nfse_document_id',
    'boleto_document_id',
])]
class ReconciliationItem extends Model
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function reconciliation(): BelongsTo
    {
        return $this->belongsTo(Reconciliation::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(
            ReconciliationGroup::class,
            'reconciliation_group_id'
        );
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function nfseDocument(): BelongsTo
    {
        return $this->belongsTo(NfseDocument::class);
    }

    public function boletoDocument(): BelongsTo
    {
        return $this->belongsTo(BoletoDocument::class);
    }

    public function discrepancies(): HasMany
    {
        return $this->hasMany(ReconciliationDiscrepancy::class);
    }
}