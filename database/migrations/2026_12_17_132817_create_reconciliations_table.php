<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reconciliations', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');

            $table->string('status', 20)->default('pending');
            $table->string('result', 30)->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['company_id', 'id'],
                'reconciliations_company_id_unique'
            );

            $table->index(
                ['company_id', 'status'],
                'reconciliations_company_status_index'
            );

            $table->index(
                ['company_id', 'created_at'],
                'reconciliations_company_created_at_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE reconciliations
            ADD CONSTRAINT reconciliations_status_check
            CHECK (status IN (
                'pending',
                'processing',
                'completed',
                'failed'
            ))
        ");

        DB::statement("
            ALTER TABLE reconciliations
            ADD CONSTRAINT reconciliations_result_check
            CHECK (
                result IS NULL OR result IN (
                    'matched',
                    'with_alerts',
                    'with_blockers',
                    'manual_review'
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('reconciliations');
    }
};