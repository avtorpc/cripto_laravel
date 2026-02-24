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
        Schema::create('crypto_orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('crypto_users')
                ->cascadeOnDelete();

            $table->foreignId('balance_id')
                ->constrained('crypto_balance')
                ->cascadeOnDelete();

            $table->enum('type', ['buy','sell','withdraw','deposit']);
            $table->decimal('amount', 24, 12);
            $table->decimal('price', 24, 12)->default(0);

            $table->enum('status', ['pending', 'completed', 'cancelled'])
                ->default('pending');

            $table->string('order_hash')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_orders');
    }
};
