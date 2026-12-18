<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approval_history', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('approval_id');

            $table->string('event_type', 40);
            $table->string('actor_type', 30);
            $table->unsignedBigInteger('actor_user_id')->nullable();

            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();

            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->unique(
                ['company_id', 'id'],
                'approval_history_company_id_unique'
            );

            $table->index(
                ['company_id', 'approval_id', 'created_at'],
                'approval_history_approval_created_at_index'
            );

            $table->foreign(
                ['company_id', 'approval_id'],
                'approval_history_approval_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('approvals')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'actor_user_id'],
                'approval_history_actor_foreign'
            )
                ->references(['company_id', 'user_id'])
                ->on('memberships')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE approval_history
            ADD CONSTRAINT approval_history_event_type_check
            CHECK (
                event_type IN (
                    'requested',
                    'approved',
                    'rejected',
                    'returned_for_correction'
                )
            )
        ");

        DB::statement("
            ALTER TABLE approval_history
            ADD CONSTRAINT approval_history_actor_type_check
            CHECK (
                actor_type IN ('user', 'system', 'agent')
            )
        ");

        DB::statement("
            ALTER TABLE approval_history
            ADD CONSTRAINT approval_history_actor_consistency_check
            CHECK (
                (actor_type = 'user' AND actor_user_id IS NOT NULL)
                OR
                (actor_type IN ('system', 'agent') AND actor_user_id IS NULL)
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_history');
    }
};