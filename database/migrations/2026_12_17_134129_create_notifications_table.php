<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->unsignedBigInteger('company_id');

            $table->string('type');
            $table->morphs('notifiable');

            $table->text('data');
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index(
                ['company_id', 'created_at'],
                'notifications_company_created_at_index'
            );

            $table->index(
                ['company_id', 'read_at'],
                'notifications_company_read_at_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};