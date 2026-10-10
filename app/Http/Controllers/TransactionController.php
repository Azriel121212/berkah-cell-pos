<?php

namespace App\Http\Controllers;

use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'product_type' => 'required|in:digital,physical',
            'target_number' => 'nullable|string',
            'delivery_option' => 'nullable|in:delivery,pickup',
        ]);

        $user = Auth::user();

        // Get Product
        if ($request->product_type === 'digital') {
            $product = DigitalProduct::findOrFail($request->product_id);
        } else {
            $product = PhysicalProduct::findOrFail($request->product_id);
            // Check stock
            if ($product->stock <= 0) {
                return back()->with('error', 'Stok produk habis.');
            }
        }

        // Create transaction
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'product_type' => $request->product_type,
            'product_id' => $product->id,
            'amount' => $product->price,
            'target_number' => $request->target_number,
            'delivery_option' => $request->delivery_option,
            'status' => 'PENDING',
        ]);

        // Setup Midtrans
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'TRX-' . $transaction->id . '-' . time(),
                'gross_amount' => $transaction->amount,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'item_details' => [
                [
                    'id' => $product->id,
                    'price' => $product->price,
                    'quantity' => 1,
                    'name' => substr($product->name, 0, 50),
                ]
            ]
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $transaction->update(['snap_token' => $snapToken]);
            
            // Redirect to a payment page or return the token to frontend
            return redirect()->route('transactions.show', $transaction->id);
        } catch (\Exception $e) {
            $transaction->delete();
            return back()->with('error', 'Gagal membuat transaksi: Pastikan API Key Midtrans Anda valid. Error: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('Customer/Transactions/Show', [
            'transaction' => $transaction,
            'product' => $transaction->product,
            'clientKey' => config('services.midtrans.client_key'),
            'isProduction' => config('services.midtrans.is_production'),
        ]);
    }

    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($trx) {
                $trx->product = $trx->product;
                return $trx;
            });

        return Inertia::render('Customer/Transactions/Index', [
            'transactions' => $transactions,
        ]);
    }

    public function webhook(Request $request)
    {
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $transactionStatus = $notif->transaction_status;
        $orderIdFull = $notif->order_id;
        // orderIdFull is TRX-ID-TIME
        $parts = explode('-', $orderIdFull);
        $transactionId = $parts[1] ?? null;

        $transaction = Transaction::find($transactionId);
        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
            $transaction->status = 'SUCCESS';
            $transaction->payment_type = $notif->payment_type;
            
            // If physical product, reduce stock
            if ($transaction->product_type === 'physical') {
                $product = PhysicalProduct::find($transaction->product_id);
                if ($product) {
                    $product->decrement('stock');
                }
            }
        } elseif ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $transaction->status = 'FAILED';
        } elseif ($transactionStatus == 'pending') {
            $transaction->status = 'PENDING';
        }

        $transaction->save();

        return response()->json(['status' => 'success']);
    }
}
