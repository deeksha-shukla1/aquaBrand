<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabelType extends Model
{
    protected $fillable = ['label_name', 'description'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
