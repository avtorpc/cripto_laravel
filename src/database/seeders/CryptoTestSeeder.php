<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CryptoTestSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Создаем пользователей
        $users = [
            ['name' => 'Alice', 'email' => 'alice@example.com', 'password' => Hash::make('password')],
            ['name' => 'Bob', 'email' => 'bob@example.com', 'password' => Hash::make('password')],
            ['name' => 'Charlie', 'email' => 'charlie@example.com', 'password' => Hash::make('password')],
        ];

        foreach ($users as $user) {
            $userId = DB::table('crypto_users')->insertGetId($user);

            // 2️⃣ Создаем баланс для каждого пользователя
            $balanceId = DB::table('crypto_balance')->insertGetId([
                'user_id' => $userId,
                'balance' => rand(1, 100) + rand(0, 99)/100, // случайный баланс
                'currency' => 'BTC',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 3️⃣ Создаем несколько транзакций
            DB::table('crypto_transactions')->insert([
                [
                    'balance_id' => $balanceId,
                    'type' => 'deposit',
                    'amount' => rand(1, 50) + rand(0, 99)/100,
                    'status' => 'confirmed',
                    'tx_hash' => Str::random(64),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'balance_id' => $balanceId,
                    'type' => 'withdraw',
                    'amount' => rand(1, 30) + rand(0, 99)/100,
                    'status' => 'pending',
                    'tx_hash' => Str::random(64),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);

            // 4️⃣ Создаем логи событий
            DB::table('crypto_logs')->insert([
                'user_id' => $userId,
                'event' => 'User created with balance',
                'payload' => json_encode(['balance_id' => $balanceId]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
