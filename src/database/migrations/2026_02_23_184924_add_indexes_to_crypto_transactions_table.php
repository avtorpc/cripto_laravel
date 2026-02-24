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
        Schema::table('crypto_transactions', function (Blueprint $table) {
            $table->index('balance_id');                // быстрый поиск транзакций по балансу
            $table->index('type');                      // фильтрация deposit / withdraw
            $table->index('status');                    // pending / confirmed
            $table->unique('tx_hash');                   // поиск по hash транзакции
            $table->index(['balance_id', 'created_at']); // история операций пользователя
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crypto_transactions', function (Blueprint $table) {
            $table->dropIndex(['balance_id']);
            $table->dropIndex(['type']);
            $table->dropIndex(['status']);
            $table->dropIndex(['tx_hash']);
            $table->dropIndex(['balance_id', 'created_at']);
        });
    }
};
