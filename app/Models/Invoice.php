<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'invoice_date', 'customer_id', 'order_id', 'total_amount'];

    protected $casts = ['invoice_date' => 'date'];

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
        $next = $last ? (intval(substr($last->invoice_number, 4)) + 1) : 1;
        return 'INV-' . date('Y') . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
