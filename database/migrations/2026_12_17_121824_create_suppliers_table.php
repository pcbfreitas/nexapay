<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');

            $table->string('legal_name', 255);
            $table->string('trade_name', 255)->nullable();

            $table->string('document_number', 14);

            $table->string('email', 255)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('address', 500)->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['company_id', 'document_number'],
                'suppliers_company_document_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'suppliers_company_id_unique'
            );

            $table->index(
                ['company_id', 'is_active'],
                'suppliers_company_active_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};