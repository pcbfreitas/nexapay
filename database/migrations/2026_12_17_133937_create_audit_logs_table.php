<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('actor_type', 30);
            $table->string('action', 100);

            $table->string('entity_type', 100);
            $table->unsignedBigInteger('entity_id');

            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('metadata')->nullable();

            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(
                ['company_id', 'created_at'],
                'audit_logs_company_created_at_index'
            );

            $table->index(
                ['company_id', 'user_id', 'created_at'],
                'audit_logs_company_user_created_at_index'
            );

            $table->index(
                ['company_id', 'entity_type', 'entity_id'],
                'audit_logs_company_entity_index'
            );

            $table->index(
                ['company_id', 'action', 'created_at'],
                'audit_logs_company_action_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'user_id']
            )
                ->references(['company_id', 'user_id'])
                ->on('memberships')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE audit_logs
            ADD CONSTRAINT audit_logs_actor_type_check
            CHECK (
                actor_type IN ('user', 'system', 'agent')
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};