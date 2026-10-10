<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use Illuminate\Http\Request;

class DigitalProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Admin/DigitalProducts/Index', [
            'products' => DigitalProduct::orderBy('created_at', 'desc')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code'           => 'required|string|unique:digital_products,code',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'provider_price' => 'required|numeric|min:0',
            'status'         => 'required|in:active,inactive',
        ]);

        DigitalProduct::create($request->all());

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DigitalProduct $digitalProduct)
    {
        $request->validate([
            'code'           => 'required|string|unique:digital_products,code,' . $digitalProduct->id,
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'provider_price' => 'required|numeric|min:0',
            'status'         => 'required|in:active,inactive',
        ]);

        $digitalProduct->update($request->all());

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DigitalProduct $digitalProduct)
    {
        $digitalProduct->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function print()
    {
        $products = DigitalProduct::where('status', 'active')
            ->orderBy('provider')
            ->orderBy('price')
            ->get();
            
        return inertia('Admin/DigitalProducts/Print', [
            'products' => $products
        ]);
    }
}
