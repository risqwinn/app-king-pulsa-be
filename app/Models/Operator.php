<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Operator extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'code', 'logo', 'is_active'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
