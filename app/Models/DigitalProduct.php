<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'price', 'provider_price', 'status',
    ];
}
