<?php

use App\PaymentStatus;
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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('order_id')->nullable(false)->foreignUuid('order_id')->references('id')->on('orders')->cascadeOnDelete();

            $table->decimal('price', 12, 6)->nullable(false);

            $table->enum('payment_status', PaymentStatus::cases())->default(PaymentStatus::PENDING);
            $table->string('payment_method')->nullable(true);
            $table->text('event_log')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
