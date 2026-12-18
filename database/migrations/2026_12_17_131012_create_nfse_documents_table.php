<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nfse_documents', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('document_id');
            $table->string('document_type', 20)->default('nfse');

            $table->string('access_key', 100)->nullable();
            $table->string('series', 20)->nullable();
            $table->string('verification_code', 100)->nullable();

            $table->date('competence_date')->nullable();

            $table->string('service_code', 50)->nullable();
            $table->text('service_description')->nullable();

            $table->decimal('iss_rate', 7, 4)->nullable();
            $table->decimal('iss_amount', 15, 2)->nullable();

            $table->timestamps();

            $table->unique(
                ['company_id', 'document_id'],
                'nfse_documents_company_document_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'nfse_documents_company_id_unique'
            );

            $table->index(
                ['company_id', 'access_key'],
                'nfse_documents_company_access_key_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'document_id', 'document_type'],
                'nfse_documents_document_type_foreign'
            )
                ->references(['company_id', 'id', 'document_type'])
                ->on('documents')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE nfse_documents
            ADD CONSTRAINT nfse_documents_iss_rate_check
            CHECK (iss_rate IS NULL OR (iss_rate >= 0 AND iss_rate <= 100))
        ");

        DB::statement("
            ALTER TABLE nfse_documents
            ADD CONSTRAINT nfse_documents_iss_amount_check
            CHECK (iss_amount IS NULL OR iss_amount >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('nfse_documents');
    }
};