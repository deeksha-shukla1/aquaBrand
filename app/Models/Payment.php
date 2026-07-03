<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payment_number', 'payment_date', 'customer_id', 'order_id', 'amount', 'payment_mode', 'remarks'
    ];

    protected $casts = ['payment_date' => 'date'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public static function generateNumber(): string
    {
        $last = self::latest('id')->first();
        $next = $last ? (intval(substr($last->payment_number, 4)) + 1) : 1;
        return 'PAY-' . date('Y') . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function getPaymentModeLabelAttribute(): string
    {
        return match($this->payment_mode) {
            'bank_transfer' => 'Bank Transfer',
            default         => strtoupper($this->payment_mode),
        };
    }
}
