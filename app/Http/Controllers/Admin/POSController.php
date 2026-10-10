<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use App\Models\Transaction;
use App\Models\Debt;
use Illuminate\Support\Facades\Auth;

class POSController extends Controller
{
    public function index()
    {
        $digitalProducts = DigitalProduct::where('status', 'active')->get();
        $physicalProducts = PhysicalProduct::where('status', 'active')->get();

        return Inertia::render('Admin/POS/Index', [
            'digitalProducts' => $digitalProducts,
            'physicalProducts' => $physicalProducts,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:digital,physical',
            'items.*.id' => 'required|integer',
            'items.*.price' => 'required|numeric',
            'items.*.quantity' => 'required|integer|min:1',
            'paid_amount' => 'required|numeric|min:0',
            'is_debt' => 'boolean',
        ]);

        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        if ($validated['is_debt'] ?? false) {
            $remaining = $totalAmount - $validated['paid_amount'];
            if ($remaining > 0) {
                Debt::create([
                    'customer_name' => $validated['customer_name'] ?: 'Pelanggan Toko',
                    'total_amount' => $totalAmount,
                    'paid_amount' => $validated['paid_amount'],
                    'remaining_amount' => $remaining,
                    'status' => 'UNPAID'
                ]);
            }
        }

        foreach ($validated['items'] as $item) {
            for ($i = 0; $i < $item['quantity']; $i++) {
                Transaction::create([
                    'user_id' => Auth::id(),
                    'customer_name' => $validated['customer_name'] ?: 'Pelanggan Toko',
                    'product_type' => $item['type'],
                    'product_id' => $item['id'],
                    'status' => 'SUCCESS',
                    'is_pos' => true,
                    'payment_type' => 'cash',
                ]);
            }

            if ($item['type'] === 'physical') {
                $product = PhysicalProduct::find($item['id']);
                if ($product && $product->stock >= $item['quantity']) {
                    $product->decrement('stock', $item['quantity']);
                }
            }
        }

        return redirect()->route('admin.pos.index')->with('success', 'Transaksi berhasil disimpan!');
    }
}
