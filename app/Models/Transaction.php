<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id', 'customer_name', 'product_type', 'product_id', 'amount', 'target_number', 
        'delivery_option', 'status', 'snap_token', 'payment_type', 'is_pos'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Since product is polymorphic manually (digital/physical), we can use accessors
    public function getProductAttribute()
    {
        if ($this->product_type === 'digital') {
            return DigitalProduct::find($this->product_id);
        }
        return PhysicalProduct::find($this->product_id);
    }
}
