<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_rows', function (Blueprint $table) {
            $table->id();

            $table->uuid('order_id')->nullable(false)->foreignUuid('order_id')->references('id')->on('orders')->cascadeOnDelete();

            $table->string('sku')->nullable(false);
            $table->string('title')->nullable(false);
            $table->decimal('unit_price', 12, 6)->nullable(false);
            $table->decimal('unit_tax', 12, 6)->nullable(false);
            $table->decimal('vat', 4, 2)->nullable(false);
            $table->integer('quantity')->nullable(false);

            $table->decimal('unit_discount', 12, 6)->default(0);
            $table->decimal('discount', 12, 6)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_rows');
    }
};
