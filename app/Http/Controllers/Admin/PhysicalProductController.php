<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhysicalProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhysicalProductController extends Controller
{
    public function index()
    {
        return inertia('Admin/PhysicalProducts/Index', [
            'products' => PhysicalProduct::orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'price', 'stock']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        PhysicalProduct::create($data);

        return back()->with('success', 'Produk fisik berhasil ditambahkan.');
    }

    public function update(Request $request, PhysicalProduct $physicalProduct)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'price', 'stock']);

        if ($request->hasFile('image')) {
            if ($physicalProduct->image) {
                Storage::disk('public')->delete($physicalProduct->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $physicalProduct->update($data);

        return back()->with('success', 'Produk fisik berhasil diperbarui.');
    }

    public function adjustStock(Request $request, PhysicalProduct $physicalProduct)
    {
        $request->validate(['stock' => 'required|integer|min:0']);
        $physicalProduct->update(['stock' => $request->stock]);

        return back()->with('success', 'Stok berhasil disesuaikan.');
    }

    public function destroy(PhysicalProduct $physicalProduct)
    {
        if ($physicalProduct->image) {
            Storage::disk('public')->delete($physicalProduct->image);
        }
        $physicalProduct->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
