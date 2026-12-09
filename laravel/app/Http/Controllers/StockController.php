<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('product')->get();
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stocks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id|unique:stocks,product_id',
            'quantity'   => 'required|integer|min:0',
        ]);

        Stock::create($data);

        return redirect()->route('stocks.index')->with('success', 'Stok berhasil ditambahkan.');
    }

    public function edit(Stock $stock)
    {
        $products = Product::all();
        return view('stocks.edit', compact('stock', 'products'));
    }

    public function update(Request $request, Stock $stock)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id|unique:stocks,product_id,' . $stock->id,
            'quantity'   => 'required|integer|min:0',
        ]);

        $stock->update($data);

        return redirect()->route('stocks.index')->with('success', 'Stok berhasil diubah.');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Stok berhasil dihapus.');
    }

    // REST API GET semua stok
    public function apiIndex()
    {
        $stocks = Stock::with('product')->get();
        return response()->json(['data' => $stocks], 200);
    }

    // REST API GET detail stok by ID
    public function apiShow($id)
    {
        $stock = Stock::with('product')->find($id);

        if (!$stock) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json(['data' => $stock], 200);
    }
}