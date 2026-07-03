<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabelDesign extends Model
{
    protected $fillable = [
        'customer_id', 'design_name', 'design_version', 'file_path', 'file_type', 'remarks', 'is_current'
    ];

    protected $casts = ['is_current' => 'boolean'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
