<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'customer_code', 'company_name', 'contact_person', 'mobile',
        'email', 'gst_number', 'address', 'customer_type', 'status'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function labelDesigns()
    {
        return $this->hasMany(LabelDesign::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public static function generateCode(): string
    {
        $last = self::latest('id')->first();
        $next = $last ? (intval(substr($last->customer_code, 4)) + 1) : 1;
        return 'CUST' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function getCustomerTypeLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->customer_type));
    }
}
