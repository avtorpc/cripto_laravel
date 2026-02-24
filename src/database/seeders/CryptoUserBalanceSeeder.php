<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CryptoUser;
use App\Models\CryptoBalance;

class CryptoUserBalanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = CryptoUser::factory()->count(5)->create();

        foreach ($users as $user) {
            CryptoBalance::factory()->count(2)->create([
                'user_id' => $user->id
            ]);
        }
    }
}
