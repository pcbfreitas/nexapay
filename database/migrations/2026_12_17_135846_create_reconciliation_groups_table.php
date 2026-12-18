<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reconciliation_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('reconciliation_id');
            $table->timestamps();

            $table->unique(
                ['company_id', 'id', 'reconciliation_id'],
                'reconciliation_groups_company_id_id_reconciliation_id_unique'
            );

            $table->foreign('company_id', 'reconciliation_groups_company_fk')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'reconciliation_id'],
                'reconciliation_groups_company_reconciliation_fk'
            )
                ->references(['company_id', 'id'])
                ->on('reconciliations')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliation_groups');
    }
};