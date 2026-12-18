<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boleto_documents', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('document_id');
            $table->string('document_type', 20)->default('boleto');

            $table->string('barcode', 100)->nullable();
            $table->string('digitable_line', 100)->nullable();

            $table->string('beneficiary_name', 255)->nullable();
            $table->string('beneficiary_document', 14)->nullable();

            $table->string('our_number', 50)->nullable();

            $table->date('due_date')->nullable();

            $table->decimal('discount_amount', 15, 2)->nullable();
            $table->decimal('interest_amount', 15, 2)->nullable();
            $table->decimal('fine_amount', 15, 2)->nullable();

            $table->timestamps();

            $table->unique(
                ['company_id', 'document_id'],
                'boleto_documents_company_document_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'boleto_documents_company_id_unique'
            );

            $table->index(
                ['company_id', 'barcode'],
                'boleto_documents_company_barcode_index'
            );

            $table->index(
                ['company_id', 'digitable_line'],
                'boleto_documents_company_digitable_line_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'document_id', 'document_type'],
                'boleto_documents_document_type_foreign'
            )
                ->references(['company_id', 'id', 'document_type'])
                ->on('documents')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE boleto_documents
            ADD CONSTRAINT boleto_documents_document_type_check
            CHECK (document_type = 'boleto')
        ");

        DB::statement("
            ALTER TABLE boleto_documents
            ADD CONSTRAINT boleto_documents_discount_check
            CHECK (discount_amount IS NULL OR discount_amount >= 0)
        ");

        DB::statement("
            ALTER TABLE boleto_documents
            ADD CONSTRAINT boleto_documents_interest_check
            CHECK (interest_amount IS NULL OR interest_amount >= 0)
        ");

        DB::statement("
            ALTER TABLE boleto_documents
            ADD CONSTRAINT boleto_documents_fine_check
            CHECK (fine_amount IS NULL OR fine_amount >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('boleto_documents');
    }
};