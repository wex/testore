<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\PaymentStatus;
use App\ShippingStatus;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_events', function (Blueprint $table) {
            $table->id();

            $table->uuid('order_id')->nullable(false)->foreignUuid('order_id')->references('id')->on('orders')->cascadeOnDelete();

            $table->enum('shipping_status', ShippingStatus::cases())->nullable(false);
            $table->enum('payment_status', PaymentStatus::cases())->nullable(false);
            $table->text('event_log')->nullable(true);

            $table->timestamps();
        });

        try {

            DB::connection()->getPdo()->exec(<<<SQL
                CREATE TRIGGER `orders_after_update` AFTER UPDATE ON `orders` FOR EACH ROW
                BEGIN
                    IF (
                        (IFNULL(NEW.payment_status, '') != IFNULL(OLD.payment_status, '')) OR
                        (IFNULL(NEW.shipping_status, '') != IFNULL(OLD.shipping_status, '')) OR
                        (IFNULL(NEW.event_log, '') != IFNULL(OLD.event_log, ''))
                    ) THEN
                        INSERT INTO `order_events` (
                            `order_id`,
                            `shipping_status`,
                            `payment_status`,
                            `event_log`,
                            `created_at`
                        ) VALUES (
                            NEW.`id`,
                            NEW.`shipping_status`,
                            NEW.`payment_status`,
                            NEW.`event_log`,
                            NEW.`updated_at`
                        );
                    END IF;
                END;
            SQL);

            DB::connection()->getPdo()->exec(<<<SQL
                CREATE TRIGGER `orders_after_insert` AFTER INSERT ON `orders` FOR EACH ROW
                BEGIN
                    INSERT INTO `order_events` (
                        `order_id`,
                        `shipping_status`,
                        `payment_status`,
                        `event_log`,
                        `created_at`
                    ) VALUES (
                        NEW.`id`,
                        NEW.`shipping_status`,
                        NEW.`payment_status`,
                        NEW.`event_log`,
                        NEW.`created_at`
                    );
                END;
            SQL);

        } catch (\Exception $e) {}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_events');

        try {

            DB::connection()->getPdo()->exec('DROP TRIGGER `orders_after_insert`');
            DB::connection()->getPdo()->exec('DROP TRIGGER `orders_after_update`');

        } catch (\Exception $e) {}
    }
};
