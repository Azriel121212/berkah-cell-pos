<?php

namespace App\Http\Controllers;

use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        return inertia('Shop/Index', [
            'featured_digital' => DigitalProduct::where('status', 'active')->take(4)->get(),
            'featured_physical' => PhysicalProduct::where('stock', '>', 0)->take(4)->get(),
        ]);
    }

    public function digital()
    {
        return inertia('Shop/Digital', [
            'products' => DigitalProduct::where('status', 'active')->get(),
        ]);
    }

    public function physical()
    {
        return inertia('Shop/Physical', [
            'products' => PhysicalProduct::all(),
        ]);
    }
}
