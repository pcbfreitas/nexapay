<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reconciliation_discrepancies', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('reconciliation_id');
            $table->unsignedBigInteger('reconciliation_item_id')->nullable();

            $table->string('rule_code', 100);
            $table->string('type', 50);
            $table->string('severity', 20);
            $table->string('status', 30)->default('open');

            $table->text('description');

            $table->text('expected_value')->nullable();
            $table->text('actual_value')->nullable();

            $table->text('resolution_notes')->nullable();

            $table->unsignedBigInteger('resolved_by_user_id')->nullable();
            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['company_id', 'id'],
                'reconciliation_discrepancies_company_id_unique'
            );

            $table->index(
                ['company_id', 'reconciliation_id', 'severity'],
                'reconciliation_discrepancies_severity_index'
            );

            $table->index(
                ['company_id', 'reconciliation_id', 'status'],
                'reconciliation_discrepancies_status_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'reconciliation_id'],
                'reconciliation_discrepancies_reconciliation_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('reconciliations')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'reconciliation_item_id', 'reconciliation_id'],
                'reconciliation_discrepancies_item_foreign'
            )
                ->references(['company_id', 'id', 'reconciliation_id'])
                ->on('reconciliation_items')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'resolved_by_user_id'],
                'reconciliation_discrepancies_resolved_by_foreign'
            )
                ->references(['company_id', 'user_id'])
                ->on('memberships')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE reconciliation_discrepancies
            ADD CONSTRAINT reconciliation_discrepancies_severity_check
            CHECK (severity IN ('alert', 'blocker'))
        ");

        DB::statement("
            ALTER TABLE reconciliation_discrepancies
            ADD CONSTRAINT reconciliation_discrepancies_status_check
            CHECK (status IN ('open', 'resolved', 'ignored'))
        ");

        DB::statement("
            ALTER TABLE reconciliation_discrepancies
            ADD CONSTRAINT reconciliation_discrepancies_resolution_check
            CHECK (
                (
                    status = 'open'
                    AND resolved_at IS NULL
                    AND resolved_by_user_id IS NULL
                )
                OR
                (
                    status IN ('resolved', 'ignored')
                    AND resolved_at IS NOT NULL
                    AND resolved_by_user_id IS NOT NULL
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliation_discrepancies');
    }
};