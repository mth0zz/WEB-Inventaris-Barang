<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::with('store')->latest()->get();
        return view('stocks.index', compact('products'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $stores = Store::all();
        return view('stocks.edit', compact('product', 'stores'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'store_id' => 'nullable|exists:stores,id',
        ]);

        $product = Product::findOrFail($id);
        $product->stock = $request->stock;
        $product->store_id = $request->store_id;
        $product->save();

        return redirect()->route('stocks.index')->with('success', 'Stok diperbarui');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->stock = 0;
        $product->save();
        return redirect()->route('stocks.index')->with('success', 'Stok direset');
    }
}
