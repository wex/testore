<?php

use App\ProductState;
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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->enum('state', ProductState::cases())->default(ProductState::ACTIVE);

            $table->string('sku')->nullable(false)->unique(true);
            $table->string('title')->nullable(false);
            $table->text('description')->nullable(true);
            $table->string('slug')->nullable(false)->unique(true);

            $table->integer('price')->nullable(false);
            $table->decimal('vat', 4, 2)->nullable(false);

            $table->integer('batch')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
