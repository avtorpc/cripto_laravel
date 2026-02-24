<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoUser extends Model
{
    use HasFactory;

    protected $table = 'crypto_users';

    protected $fillable = ['name', 'email', 'password'];

    // Связь с балансами
    public function balances()
    {
        return $this->hasMany(CryptoBalance::class, 'user_id');
    }

    // Связь с транзакциями через баланс
    public function transactions()
    {
        return $this->hasManyThrough(
            CryptoTransaction::class,
            CryptoBalance::class,
            'user_id',      // Foreign key у balances
            'balance_id',   // Foreign key у transactions
            'id',           // Local key у users
            'id'            // Local key у balances
        );
    }

    // Связь с ордерами
    public function orders()
    {
        return $this->hasMany(CryptoOrder::class, 'user_id');
    }

    // Связь с логами
    public function logs()
    {
        return $this->hasMany(CryptoLog::class, 'user_id');
    }
}
