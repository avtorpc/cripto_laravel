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
        Schema::table('crypto_balance', function (Blueprint $table) {
            // уникальный баланс пользователя по валюте
            $table->unique(['user_id', 'currency'], 'crypto_balance_user_currency_unique');

            // индекс для быстрых выборок по валюте
            $table->index('currency', 'crypto_balance_currency_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crypto_balance', function (Blueprint $table) {
            $table->dropUnique('crypto_balance_user_currency_unique');
            $table->dropIndex('crypto_balance_currency_index');
        });
    }
};
