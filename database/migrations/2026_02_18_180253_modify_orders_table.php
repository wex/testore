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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('email')->nullable(false);
            $table->string('phone')->nullable(false);

            $table->string('firstname')->nullable(false);
            $table->string('lastname')->nullable(false);

            $table->string('shipping_street')->nullable(false);
            $table->string('shipping_street2')->nullable(false);
            $table->string('shipping_zip')->nullable(false);
            $table->string('shipping_city')->nullable(false);
            $table->string('shipping_country')->nullable(false);

            $table->boolean('terms_accepted')->nullable(false)->default(false);
            $table->boolean('newsletter')->nullable(false)->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'email', 'phone', 'firstname', 'lastname',
                'shipping_street', 'shipping_street2', 'shipping_zip', 'shipping_city',
                'shipping_country', 'terms_accepted', 'newsletter'
            ]);
        });
    }
};
