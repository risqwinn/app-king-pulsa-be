<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopUpTransaction extends Model
{
    protected $fillable = ['user_id', 'wallet_id', 'amount', 'payment_method', 'status', 'expired_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
