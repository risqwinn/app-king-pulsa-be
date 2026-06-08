<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['operator_id', 'category_id', 'name', 'code', 'price', 'selling_price', 'is_active'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
