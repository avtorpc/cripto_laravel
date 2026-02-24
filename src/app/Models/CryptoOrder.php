<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoOrder extends Model
{
    use HasFactory;

    protected $table = 'crypto_orders';

    protected $fillable = [
        'user_id', 'balance_id', 'type', 'amount', 'price', 'status', 'order_hash'
    ];

    // Связь с пользователем
    public function user()
    {
        return $this->belongsTo(CryptoUser::class, 'user_id');
    }

    // Связь с балансом
    public function balance()
    {
        return $this->belongsTo(CryptoBalance::class, 'balance_id');
    }
}
