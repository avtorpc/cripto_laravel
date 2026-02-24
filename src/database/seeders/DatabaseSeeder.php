<?php

namespace Database\Seeders;

use App\Models\CryptoUser;
use App\Models\CryptoBalance;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $currencies = ['BTC', 'ETH', 'USDT'];

        // Тестовый пользователь
        $testUser = CryptoUser::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // выбираем случайные 2 валюты без повторений
        $selectedCurrencies = collect($currencies)->random(2);

        foreach ($selectedCurrencies as $currency) {
            CryptoBalance::factory()->create([
                'user_id' => $testUser->id,
                'currency' => $currency,
            ]);
        }

        // ещё 5 пользователей
        $users = CryptoUser::factory()->count(5)->create();

        foreach ($users as $user) {
            $selectedCurrencies = collect($currencies)->random(2);

            foreach ($selectedCurrencies as $currency) {
                CryptoBalance::factory()->create([
                    'user_id' => $user->id,
                    'currency' => $currency,
                ]);
            }
        }
    }
}
