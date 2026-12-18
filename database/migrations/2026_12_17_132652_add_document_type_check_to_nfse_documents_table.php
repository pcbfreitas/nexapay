<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE nfse_documents
            ADD CONSTRAINT nfse_documents_document_type_check
            CHECK (document_type = 'nfse')
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE nfse_documents
            DROP CHECK nfse_documents_document_type_check
        ");
    }
};