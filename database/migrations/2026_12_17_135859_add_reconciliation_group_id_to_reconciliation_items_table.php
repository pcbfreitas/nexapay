<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reconciliation_items', function (Blueprint $table) {
            $table->unsignedBigInteger('reconciliation_group_id')
                ->after('reconciliation_id');

            $table->index(
                ['company_id', 'reconciliation_group_id', 'reconciliation_id'],
                'reconciliation_items_group_reconciliation_idx'
            );

            $table->foreign(
                ['company_id', 'reconciliation_group_id', 'reconciliation_id'],
                'reconciliation_items_company_group_reconciliation_fk'
            )
                ->references(['company_id', 'id', 'reconciliation_id'])
                ->on('reconciliation_groups')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reconciliation_items', function (Blueprint $table) {
            $table->dropForeign(
                'reconciliation_items_company_group_reconciliation_fk'
            );

            $table->dropIndex(
                'reconciliation_items_group_reconciliation_idx'
            );

            $table->dropColumn('reconciliation_group_id');
        });
    }
};