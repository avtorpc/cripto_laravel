<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoTransaction extends Model
{
    use HasFactory;

    protected $table = 'crypto_transactions';

    protected $fillable = ['balance_id', 'type', 'amount', 'status', 'tx_hash'];

    // Связь с балансом
    public function balance()
    {
        return $this->belongsTo(CryptoBalance::class, 'balance_id');
    }

    // Связь с пользователем через баланс
    public function user()
    {
        return $this->hasOneThrough(
            CryptoUser::class,
            CryptoBalance::class,
            'id',        // Local key у balances
            'id',        // Local key у users
            'balance_id',// Foreign key у transactions
            'user_id'    // Foreign key у balances
        );
    }
}
