<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Transaction::where('status', 'SUCCESS')->sum('amount');
        $totalTransactions = Transaction::count();
        $totalDigitalProducts = DigitalProduct::count();
        $totalPhysicalProducts = PhysicalProduct::count();
        
        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function($trx) {
                $trx->product = $trx->product;
                return $trx;
            });

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'revenue' => $totalRevenue,
                'transactions' => $totalTransactions,
                'digital_products' => $totalDigitalProducts,
                'physical_products' => $totalPhysicalProducts,
            ],
            'recentTransactions' => $recentTransactions
        ]);
    }
}
