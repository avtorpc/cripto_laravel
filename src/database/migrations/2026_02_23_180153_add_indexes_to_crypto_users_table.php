<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crypto_users', function (Blueprint $table) {
            $table->index('name');
            $table->index(['email', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('crypto_users', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['email', 'name']);
        });
    }
};
