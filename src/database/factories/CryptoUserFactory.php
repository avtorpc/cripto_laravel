<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\CryptoUser;

class CryptoUserFactory extends Factory
{
    protected $model = CryptoUser::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),                       // случайное имя
            'email' => $this->faker->unique()->safeEmail(),        // уникальный email
            'password' => bcrypt('password'),                     // стандартный пароль
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
