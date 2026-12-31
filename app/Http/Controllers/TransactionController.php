<?php

namespace App\Http\Controllers;

use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Midtrans\Config;
use Midtrans\Snap;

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
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'TRX-'.$transaction->id.'-'.time(),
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
                ],
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $transaction->update(['snap_token' => $snapToken]);

            // Redirect to a payment page or return the token to frontend
            return redirect()->route('transactions.show', $transaction->id);
        } catch (\Exception $e) {
            $transaction->delete();

            return back()->with('error', 'Gagal membuat transaksi: Pastikan API Key Midtrans Anda valid. Error: '.$e->getMessage());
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
        $payload = $request->json()->all();

        foreach (['order_id', 'transaction_status', 'status_code', 'gross_amount', 'signature_key'] as $kunci) {
            if (! isset($payload[$kunci]) || $payload[$kunci] === '') {
                return response()->json(['error' => 'Payload tidak lengkap'], 400);
            }
        }

        $serverKey = (string) config('services.midtrans.server_key');
        $tandaTangan = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$serverKey);

        if ($serverKey === '' || ! hash_equals($tandaTangan, (string) $payload['signature_key'])) {
            return response()->json(['error' => 'Tanda tangan tidak sah'], 400);
        }

        $transactionId = explode('-', (string) $payload['order_id'])[1] ?? null;
        $status = (string) $payload['transaction_status'];
        $nominal = (float) $payload['gross_amount'];

        [$kode, $badan] = DB::transaction(function () use ($transactionId, $status, $payload) {
            $transaction = Transaction::whereKey($transactionId)->lockForUpdate()->first();

            if (! $transaction) {
                return [404, ['error' => 'Transaksi tidak ditemukan']];
            }

            $nominalSen = (int) round(((float) $payload['gross_amount']) * 100);
            $tagihanSen = (int) round(((float) $transaction->amount) * 100);

            if ($nominalSen !== $tagihanSen) {
                Log::warning('Midtrans: nominal notifikasi tidak cocok', [
                    'order_id' => $payload['order_id'],
                    'gross_amount' => $payload['gross_amount'],
                    'amount' => $transaction->amount,
                ]);

                return [200, ['status' => 'diabaikan', 'alasan' => 'nominal tidak cocok']];
            }

            $sudahBayar = $transaction->status === 'SUCCESS';

            if (in_array($status, ['capture', 'settlement'], true)) {
                if ($sudahBayar) {
                    return [200, ['status' => 'success', 'catatan' => 'notifikasi ulang diabaikan']];
                }

                $transaction->status = 'SUCCESS';
                $transaction->payment_type = $payload['payment_type'] ?? null;
                $transaction->save();
                $this->kurangiStok($transaction);

                return [200, ['status' => 'success']];
            }

            if (in_array($status, ['cancel', 'deny', 'expire'], true)) {
                if ($sudahBayar) {
                    $this->kembalikanStok($transaction);
                }

                $transaction->status = 'FAILED';
                $transaction->save();

                return [200, ['status' => 'success']];
            }

            if ($status === 'pending') {
                if ($sudahBayar) {
                    return [200, ['status' => 'success', 'catatan' => 'status sukses dipertahankan']];
                }

                $transaction->status = 'PENDING';
                $transaction->payment_type = $payload['payment_type'] ?? $transaction->payment_type;
                $transaction->save();

                return [200, ['status' => 'success']];
            }

            Log::info('Midtrans: status tidak dikenal diabaikan', [
                'status' => $status,
                'order_id' => $payload['order_id'],
            ]);

            return [200, ['status' => 'diabaikan', 'alasan' => 'status tidak dikenal']];
        });

        return response()->json($badan, $kode);
    }

    private function kurangiStok(Transaction $transaction): void
    {
        if ($transaction->product_type !== 'physical') {
            return;
        }

        $terpotong = PhysicalProduct::whereKey($transaction->product_id)->where('stock', '>=', 1)->decrement('stock');

        if ($terpotong === 0) {
            Log::warning('Stok habis saat pembayaran diterima', [
                'transaction_id' => $transaction->id,
                'product_id' => $transaction->product_id,
            ]);
        }
    }

    private function kembalikanStok(Transaction $transaction): void
    {
        if ($transaction->product_type !== 'physical') {
            return;
        }

        PhysicalProduct::whereKey($transaction->product_id)->increment('stock');
    }
}
