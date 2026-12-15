<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = Cart::with('items.product')
            ->firstOrCreate(['user_id' => Auth::id()]);

        return view('cart.index', compact('cart'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if (!$product->is_active) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($item?->quantity ?? 0) + $data['quantity'];

        $stock = $product->stock?->quantity ?? 0;

        if ($newQuantity > $stock) {
            return back()->with(
                'error',
                "Stok tersedia hanya {$stock}."
            );
        }

        if ($item) {
            $item->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        $item = $cart->items()
            ->with('product.stock')
            ->findOrFail($id);

        $stock = $item->product->stock?->quantity ?? 0;

        if ($data['quantity'] > $stock) {
            return back()->with('error', "Stok tersedia hanya {$stock}.");
        }

        $item->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy($id)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();

        $cart->items()->findOrFail($id)->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
