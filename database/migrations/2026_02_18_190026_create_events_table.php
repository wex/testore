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
        Schema::create('invoice_events', function (Blueprint $table) {
            $table->id();

            $table->uuid('invoice_id')->nullable(false)->foreignUuid('invoice_id')->references('id')->on('invoices')->cascadeOnDelete();

            $table->enum('payment_status', PaymentStatus::cases())->default(PaymentStatus::PENDING);
            $table->text('event_log')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_events');
    }
};
