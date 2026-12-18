<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();

            $table->string('status', 20)->default('pending');

            $table->timestamp('invited_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['company_id', 'user_id'],
                'memberships_company_user_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'memberships_company_id_id_unique'
            );

            $table->index(
                ['company_id', 'status'],
                'memberships_company_status_index'
            );
        });

        DB::statement("
            ALTER TABLE memberships
            ADD CONSTRAINT memberships_status_check
            CHECK (status IN ('pending', 'active', 'revoked'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};