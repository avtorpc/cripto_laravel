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
        Schema::table('crypto_orders', function (Blueprint $table) {
            // уникальный идентификатор ордера
            $table->unique('order_hash', 'crypto_orders_order_hash_unique');

            // быстрый поиск по статусу
            $table->index('status', 'crypto_orders_status_index');

            // для истории и аналитики — индекс по дате создания
            $table->index('created_at', 'crypto_orders_created_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crypto_orders', function (Blueprint $table) {
            $table->dropUnique('crypto_orders_order_hash_unique');
            $table->dropIndex('crypto_orders_status_index');
            $table->dropIndex('crypto_orders_created_index');
        });
    }
};
