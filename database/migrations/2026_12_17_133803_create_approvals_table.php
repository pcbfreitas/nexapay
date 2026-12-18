<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('reconciliation_id');

            $table->unsignedBigInteger('requested_by_user_id');
            $table->unsignedBigInteger('decided_by_user_id')->nullable();

            $table->string('status', 30)->default('pending');

            $table->text('request_notes')->nullable();
            $table->text('decision_notes')->nullable();

            $table->timestamp('requested_at');
            $table->timestamp('decided_at')->nullable();

            $table->timestamps();

            // A numeração das solicitações é controlada por empresa e conciliação.
            // A restrição UNIQUE correspondente é adicionada na migration posterior.
            $table->unique(
                ['company_id', 'reconciliation_id'],
                'approvals_company_reconciliation_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'approvals_company_id_unique'
            );

            $table->index(
                ['company_id', 'status'],
                'approvals_company_status_index'
            );

            $table->index(
                ['company_id', 'requested_at'],
                'approvals_company_requested_at_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'reconciliation_id']
            )
                ->references(['company_id', 'id'])
                ->on('reconciliations')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'requested_by_user_id']
            )
                ->references(['company_id', 'user_id'])
                ->on('memberships')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'decided_by_user_id']
            )
                ->references(['company_id', 'user_id'])
                ->on('memberships')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE approvals
            ADD CONSTRAINT approvals_status_check
            CHECK (
                status IN (
                    'pending',
                    'approved',
                    'rejected',
                    'returned_for_correction'
                )
            )
        ");

        DB::statement("
            ALTER TABLE approvals
            ADD CONSTRAINT approvals_decision_check
            CHECK (
                (
                    status = 'pending'
                    AND decided_by_user_id IS NULL
                    AND decided_at IS NULL
                )
                OR
                (
                    status IN (
                        'approved',
                        'rejected',
                        'returned_for_correction'
                    )
                    AND decided_by_user_id IS NOT NULL
                    AND decided_at IS NOT NULL
                )
            )
        ");

        DB::statement("
            ALTER TABLE approvals
            ADD CONSTRAINT approvals_decision_notes_check
            CHECK (
                status NOT IN ('rejected', 'returned_for_correction')
                OR (
                    decision_notes IS NOT NULL
                    AND CHAR_LENGTH(TRIM(decision_notes)) > 0
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};