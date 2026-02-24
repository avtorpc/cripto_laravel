<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoLog extends Model
{
    use HasFactory;

    protected $table = 'crypto_logs';

    protected $fillable = ['user_id', 'event', 'payload'];

    // Связь с пользователем
    public function user()
    {
        return $this->belongsTo(CryptoUser::class, 'user_id');
    }
}
