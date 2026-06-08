<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{

    protected $fillable = ['user_id', 'wallet_id', 'product_id', 'order_id', 'phone_number', 'total', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
