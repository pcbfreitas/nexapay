<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_versions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('document_id');
            $table->unsignedBigInteger('uploaded_by_user_id')->nullable();

            $table->unsignedInteger('version_number');

            $table->string('file_path', 500);
            $table->string('original_filename', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');

            $table->char('checksum', 64);

            $table->timestamp('created_at')->useCurrent();

            $table->unique(
                ['company_id', 'document_id', 'version_number'],
                'document_versions_document_version_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'document_versions_company_id_unique'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'document_id'],
                'document_versions_company_document_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('documents')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'uploaded_by_user_id'],
                'document_versions_company_uploader_foreign'
            )
                ->references(['company_id', 'user_id'])
                ->on('memberships')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE document_versions
            ADD CONSTRAINT document_versions_version_number_check
            CHECK (version_number > 0)
        ");

        DB::statement("
            ALTER TABLE document_versions
            ADD CONSTRAINT document_versions_file_size_check
            CHECK (file_size > 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('document_versions');
    }
};