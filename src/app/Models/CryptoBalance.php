<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoBalance extends Model
{
    use HasFactory;

    protected $table = 'crypto_balance';

    protected $fillable = ['user_id', 'balance', 'currency'];

    // Связь с пользователем
    public function user()
    {
        return $this->belongsTo(CryptoUser::class, 'user_id');
    }

    // Связь с транзакциями
    public function transactions()
    {
        return $this->hasMany(CryptoTransaction::class, 'balance_id');
    }

    // Связь с ордерами
    public function orders()
    {
        return $this->hasMany(CryptoOrder::class, 'balance_id');
    }
}
