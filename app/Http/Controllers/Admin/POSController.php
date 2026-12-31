<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Debt;
use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class POSController extends Controller
{
    public function index()
    {
        $digitalProducts = DigitalProduct::where('status', 'active')->get();
        // Tabel physical_products tidak punya kolom status.
        $physicalProducts = PhysicalProduct::all();

        return Inertia::render('Admin/POS/Index', [
            'digitalProducts' => $digitalProducts,
            'physicalProducts' => $physicalProducts,
        ]);
    }

    public function store(Request $request)
    {
        // Harga tidak diterima dari klien. Harga selalu diambil dari database.
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.type' => ['required', 'in:digital,physical'],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'is_debt' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            // Gabung baris produk yang sama agar stok tidak bisa dilewati
            // dengan memecah satu produk menjadi banyak baris.
            $lines = [];
            foreach ($validated['items'] as $item) {
                $key = $item['type'].':'.$item['id'];
                if (! isset($lines[$key])) {
                    $lines[$key] = [
                        'type' => $item['type'],
                        'id' => $item['id'],
                        'quantity' => 0,
                    ];
                }
                $lines[$key]['quantity'] += $item['quantity'];
            }

            // Periksa semua produk dan stok sebelum menulis data apa pun.
            $resolved = [];
            $totalAmount = 0;
            foreach ($lines as $line) {
                if ($line['type'] === 'physical') {
                    $product = PhysicalProduct::whereKey($line['id'])
                        ->lockForUpdate()
                        ->first();
                    if (! $product) {
                        throw ValidationException::withMessages([
                            'items' => 'Produk fisik tidak ditemukan.',
                        ]);
                    }
                    if ($product->stock < $line['quantity']) {
                        throw ValidationException::withMessages([
                            'items' => 'Stok produk fisik tidak cukup.',
                        ]);
                    }
                } else {
                    $product = DigitalProduct::whereKey($line['id'])
                        ->where('status', 'active')
                        ->first();
                    if (! $product) {
                        throw ValidationException::withMessages([
                            'items' => 'Produk digital tidak ditemukan atau tidak aktif.',
                        ]);
                    }
                }

                $resolved[] = ['line' => $line, 'product' => $product];
                $totalAmount += $product->price * $line['quantity'];
            }

            $customerName = ! empty($validated['customer_name'])
                ? $validated['customer_name']
                : 'Pelanggan Toko';

            if (! empty($validated['is_debt'])) {
                $remaining = $totalAmount - $validated['paid_amount'];
                if ($remaining > 0) {
                    Debt::create([
                        'customer_name' => $customerName,
                        'total_amount' => $totalAmount,
                        'paid_amount' => $validated['paid_amount'],
                        'remaining_amount' => $remaining,
                        'status' => 'UNPAID',
                    ]);
                }
            }

            foreach ($resolved as $entry) {
                $line = $entry['line'];
                $product = $entry['product'];

                for ($i = 0; $i < $line['quantity']; $i++) {
                    Transaction::create([
                        'user_id' => Auth::id(),
                        'customer_name' => $customerName,
                        'product_type' => $line['type'],
                        'product_id' => $line['id'],
                        'amount' => $product->price,
                        'status' => 'SUCCESS',
                        'is_pos' => true,
                        'payment_type' => 'cash',
                    ]);
                }

                if ($line['type'] === 'physical') {
                    $product->decrement('stock', $line['quantity']);
                }
            }
        });

        return redirect()->route('admin.pos.index')->with('success', 'Transaksi berhasil disimpan!');
    }
}
