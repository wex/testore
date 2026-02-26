<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\PaymentStatus;
use App\ShippingStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->enum('payment_status', PaymentStatus::cases())->default(PaymentStatus::PENDING);
            $table->enum('shipping_status', ShippingStatus::cases())->default(ShippingStatus::PENDING);
            $table->string('payment_method')->nullable(true);
            $table->string('shipping_method')->nullable(true);
            $table->text('event_log')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
