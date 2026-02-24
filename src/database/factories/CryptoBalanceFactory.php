<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\CryptoBalance;
use App\Models\CryptoUser;

class CryptoBalanceFactory extends Factory
{
    protected $model = CryptoBalance::class;

    public function definition(): array
    {
        return [
            'balance' => $this->faker->randomFloat(8, 0, 10),
            'currency' => $this->faker->randomElement(['BTC','ETH','USDT']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
