<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('supplier_id');

            $table->string('order_number', 50);

            $table->date('issue_date');
            $table->date('expected_delivery_date')->nullable();

            $table->decimal('total_amount', 15, 2);

            $table->string('status', 20)->default('draft');

            $table->timestamps();

            $table->unique(
                ['company_id', 'order_number'],
                'purchase_orders_company_number_unique'
            );

            $table->unique(
                ['company_id', 'id'],
                'purchase_orders_company_id_unique'
            );

            $table->index(
                ['company_id', 'status'],
                'purchase_orders_company_status_index'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'supplier_id'],
                'purchase_orders_company_supplier_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('suppliers')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE purchase_orders
            ADD CONSTRAINT purchase_orders_status_check
            CHECK (status IN (
                'draft',
                'open',
                'partially_received',
                'completed',
                'cancelled'
            ))
        ");

        DB::statement("
            ALTER TABLE purchase_orders
            ADD CONSTRAINT purchase_orders_total_amount_check
            CHECK (total_amount >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};