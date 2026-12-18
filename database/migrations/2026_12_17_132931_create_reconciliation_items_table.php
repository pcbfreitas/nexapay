<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reconciliation_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('reconciliation_id');

            $table->unsignedBigInteger('purchase_order_id')->nullable();
            $table->unsignedBigInteger('nfse_document_id')->nullable();
            $table->unsignedBigInteger('boleto_document_id')->nullable();

            $table->timestamps();

            $table->unique(
                ['company_id', 'id'],
                'reconciliation_items_company_id_unique'
            );

            $table->unique(
                ['company_id', 'reconciliation_id', 'purchase_order_id'],
                'reconciliation_items_order_unique'
            );

            $table->unique(
                ['company_id', 'reconciliation_id', 'nfse_document_id'],
                'reconciliation_items_nfse_unique'
            );

            $table->unique(
                ['company_id', 'reconciliation_id', 'boleto_document_id'],
                'reconciliation_items_boleto_unique'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'reconciliation_id'],
                'reconciliation_items_reconciliation_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('reconciliations')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'purchase_order_id'],
                'reconciliation_items_purchase_order_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('purchase_orders')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'nfse_document_id'],
                'reconciliation_items_nfse_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('nfse_documents')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'boleto_document_id'],
                'reconciliation_items_boleto_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('boleto_documents')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE reconciliation_items
            ADD CONSTRAINT reconciliation_items_exactly_one_source_check
            CHECK (
                (
                    purchase_order_id IS NOT NULL
                    AND nfse_document_id IS NULL
                    AND boleto_document_id IS NULL
                )
                OR
                (
                    purchase_order_id IS NULL
                    AND nfse_document_id IS NOT NULL
                    AND boleto_document_id IS NULL
                )
                OR
                (
                    purchase_order_id IS NULL
                    AND nfse_document_id IS NULL
                    AND boleto_document_id IS NOT NULL
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliation_items');
    }
};