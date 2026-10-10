<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Debt;

class DebtController extends Controller
{
    public function index()
    {
        $debts = Debt::orderBy('status', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return Inertia::render('Admin/Debts/Index', [
            'debts' => $debts
        ]);
    }

    public function update(Request $request, Debt $debt)
    {
        $validated = $request->validate([
            'payment' => 'required|numeric|min:1',
        ]);

        $newPaidAmount = $debt->paid_amount + $validated['payment'];
        $newRemaining = $debt->total_amount - $newPaidAmount;
        
        if ($newRemaining <= 0) {
            $newRemaining = 0;
            $newPaidAmount = $debt->total_amount;
            $status = 'PAID';
        } else {
            $status = 'UNPAID';
        }

        $debt->update([
            'paid_amount' => $newPaidAmount,
            'remaining_amount' => $newRemaining,
            'status' => $status
        ]);

        return back()->with('success', 'Pembayaran hutang berhasil dicatat!');
    }
}
