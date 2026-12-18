<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reconciliation_items', function (Blueprint $table) {
            $table->unique(
                ['company_id', 'id', 'reconciliation_id'],
                'reconciliation_items_company_id_reconciliation_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('reconciliation_items', function (Blueprint $table) {
            $table->dropUnique(
                'reconciliation_items_company_id_reconciliation_unique'
            );
        });
    }
};