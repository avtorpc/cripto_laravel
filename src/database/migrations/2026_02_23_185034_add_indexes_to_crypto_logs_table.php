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
        Schema::table('crypto_logs', function (Blueprint $table) {
            $table->index('event');                 // поиск по типу события
            $table->index('user_id');               // логи пользователя
            $table->index('created_at');            // быстрый просмотр последних событий
            $table->index(['user_id', 'created_at']); // история действий пользователя
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crypto_logs', function (Blueprint $table) {
            $table->dropIndex(['event']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['user_id', 'created_at']);
        });
    }
};
