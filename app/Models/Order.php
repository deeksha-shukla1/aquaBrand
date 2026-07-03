<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'order_date', 'customer_id', 'product_id', 'quantity',
        'unit_price', 'total_amount', 'delivery_date', 'notes',
        'label_type_id', 'label_design_id', 'status'
    ];

    protected $casts = ['order_date' => 'date', 'delivery_date' => 'date'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function labelType()
    {
        return $this->belongsTo(LabelType::class);
    }

    public function labelDesign()
    {
        return $this->belongsTo(LabelDesign::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->payments->sum('amount');
    }

    public function getOutstandingAmountAttribute(): float
    {
        return $this->total_amount - $this->total_paid;
    }

    public static function generateNumber(): string
    {
        $last = self::latest('id')->first();
        $next = $last ? (intval(substr($last->order_number, 4)) + 1) : 1;
        return 'ORD-' . date('Y') . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'       => 'warning',
            'in_production' => 'info',
            'ready'         => 'primary',
            'delivered'     => 'success',
            'closed'        => 'secondary',
            default         => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'in_production' => 'In Production',
            default         => ucfirst($this->status),
        };
    }
}
