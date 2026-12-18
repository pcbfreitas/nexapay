<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE audit_logs
            ADD CONSTRAINT audit_logs_actor_consistency_check
            CHECK (
                (
                    actor_type = 'user'
                    AND user_id IS NOT NULL
                )
                OR
                (
                    actor_type IN ('system', 'agent')
                    AND user_id IS NULL
                )
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE audit_logs
            DROP CHECK audit_logs_actor_consistency_check
        ");
    }
};