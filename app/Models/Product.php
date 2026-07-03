<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['product_name', 'product_type', 'bottle_shape', 'bottle_capacity', 'unit_price', 'status'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isCustom(): bool
    {
        return $this->product_type === 'custom';
    }
}
