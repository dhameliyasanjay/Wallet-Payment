<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_id',
        'amount',
        'type',
        'description',
    ];

    //user  
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // wallet
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
