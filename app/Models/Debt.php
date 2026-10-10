<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = [
        'customer_name',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'notes',
        'status',
    ];
}
