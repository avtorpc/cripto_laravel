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
        Schema::create('crypto_balance', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('crypto_users')
                ->cascadeOnDelete();

            $table->string('currency', 10);

            // доступный баланс
            $table->decimal('balance', 24, 12)->default(0);

            // замороженные средства
            $table->decimal('frozen_balance', 24, 12)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_balance');
    }
};
