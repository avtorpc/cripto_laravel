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
        Schema::create('crypto_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('balance_id')
                ->constrained('crypto_balance')
                ->cascadeOnDelete();

            // связь с ордером (если транзакция создана из заявки)
            $table->foreignId('order_id')
                ->nullable()
                ->constrained('crypto_orders')
                ->nullOnDelete();

            $table->enum('type', ['deposit', 'withdraw', 'fee']);
            $table->decimal('amount', 24, 12);

            // pending | confirmed | failed
            $table->string('status')->default('pending');

            // hash транзакции блокчейна
            $table->string('tx_hash')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_transactions');
    }
};
