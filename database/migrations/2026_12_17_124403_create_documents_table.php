<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('supplier_id')->nullable();

            $table->string('document_type', 20);

            $table->string('document_number', 100)->nullable();

            $table->date('issue_date')->nullable();

            $table->decimal('total_amount', 15, 2)->nullable();

            $table->string('status', 30)->default('received');

            $table->timestamps();

            $table->unique(
                ['company_id', 'id', 'document_type'],
                'documents_company_id_type_unique'
            );

            $table->index(
                ['company_id', 'status'],
                'documents_company_status_index'
            );

            $table->index(
                ['company_id', 'document_type'],
                'documents_company_type_index'
            );

            $table->index(
                ['company_id', 'supplier_id'],
                'documents_company_supplier_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'supplier_id'],
                'documents_company_supplier_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('suppliers')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE documents
            ADD CONSTRAINT documents_type_check
            CHECK (document_type IN ('nfse', 'boleto'))
        ");

        DB::statement("
            ALTER TABLE documents
            ADD CONSTRAINT documents_status_check
            CHECK (status IN (
                'received',
                'processing',
                'pending_correction',
                'ready_for_reconciliation',
                'cancelled'
            ))
        ");

        DB::statement("
            ALTER TABLE documents
            ADD CONSTRAINT documents_total_amount_check
            CHECK (total_amount IS NULL OR total_amount >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};