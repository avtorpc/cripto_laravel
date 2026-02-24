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
        Schema::create('crypto_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event'); // описание события
            $table->foreignId('user_id')->nullable()->constrained('crypto_users')->nullOnDelete();
            $table->json('payload')->nullable(); // данные в JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_logs');
    }
};
