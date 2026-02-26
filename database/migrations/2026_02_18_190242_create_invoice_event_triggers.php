<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {

            DB::connection()->getPdo()->exec(<<<SQL
                CREATE TRIGGER `invoices_after_update` AFTER UPDATE ON `invoices` FOR EACH ROW
                BEGIN
                    IF (
                        (IFNULL(NEW.payment_status, '') != IFNULL(OLD.payment_status, '')) OR
                        (IFNULL(NEW.event_log, '') != IFNULL(OLD.event_log, ''))
                    ) THEN
                        INSERT INTO `invoice_events` (
                            `invoice_id`,
                            `payment_status`,
                            `event_log`,
                            `created_at`
                        ) VALUES (
                            NEW.`id`,
                            NEW.`payment_status`,
                            NEW.`event_log`,
                            NEW.`updated_at`
                        );
                    END IF;
                END;
            SQL);

            DB::connection()->getPdo()->exec(<<<SQL
                CREATE TRIGGER `invoices_after_insert` AFTER INSERT ON `invoices` FOR EACH ROW
                BEGIN
                    INSERT INTO `invoice_events` (
                        `invoice_id`,
                        `payment_status`,
                        `event_log`,
                        `created_at`
                    ) VALUES (
                        NEW.`id`,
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
        try {
            DB::connection()->getPdo()->exec('DROP TRIGGER `invoices_after_update`');
            DB::connection()->getPdo()->exec('DROP TRIGGER `invoices_after_insert`');
        } catch (\Exception $e) {}
    }
};
