<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('purchase_order_id');

            $table->string('description', 255);

            $table->decimal('quantity', 15, 4);
            $table->decimal('unit_price', 15, 4);
            $table->decimal('total_amount', 15, 2);

            $table->timestamps();

            $table->index(
                ['company_id', 'purchase_order_id'],
                'purchase_order_items_company_order_index'
            );

            $table->unique(
                ['company_id', 'id'],
                'purchase_order_items_company_id_unique'
            );

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign(
                ['company_id', 'purchase_order_id'],
                'purchase_order_items_company_order_foreign'
            )
                ->references(['company_id', 'id'])
                ->on('purchase_orders')
                ->restrictOnDelete();
        });

        DB::statement("
            ALTER TABLE purchase_order_items
            ADD CONSTRAINT purchase_order_items_quantity_check
            CHECK (quantity > 0)
        ");

        DB::statement("
            ALTER TABLE purchase_order_items
            ADD CONSTRAINT purchase_order_items_unit_price_check
            CHECK (unit_price >= 0)
        ");

        DB::statement("
            ALTER TABLE purchase_order_items
            ADD CONSTRAINT purchase_order_items_total_amount_check
            CHECK (total_amount >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};