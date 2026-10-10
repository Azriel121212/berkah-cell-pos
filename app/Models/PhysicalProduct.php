<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhysicalProduct extends Model
{
    protected $fillable = [
        'name', 'description', 'price', 'stock', 'image',
    ];
}
