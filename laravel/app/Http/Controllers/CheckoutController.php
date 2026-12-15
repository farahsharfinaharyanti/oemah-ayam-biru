<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = Cart::with('items.product.stock')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = $cart->items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('checkout.index', compact('cart', 'total'));
    }

    // Memproses checkout dan membuat pesanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_address' => 'required|string|max:1000',
            'shipping_method' => 'required|string|max:100',
            'payment_method' => 'required|in:transfer,qris',
            'notes' => 'nullable|string|max:1000',
            'proof_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $proofPath = $request->hasFile('proof_image')
            ? $request->file('proof_image')->store('payments', 'public')
            : null;

        try {
            $order = DB::transaction(function () use ($data, $cart, $proofPath) {

                $total = 0;

                foreach ($cart->items as $item) {
                    $product = Product::where('is_active', 1)
                        ->findOrFail($item->product_id);

                    $stock = Stock::where('product_id', $product->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$stock || $item->quantity > $stock->quantity) {
                        throw new \RuntimeException(
                            "Stok {$product->name} tidak mencukupi."
                        );
                    }

                    $total += $product->price * $item->quantity;
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_code' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
                    'total_amount' => $total,
                    'shipping_address' => $data['shipping_address'],
                    'shipping_method' => $data['shipping_method'],
                    'payment_method' => $data['payment_method'],
                    'notes' => $data['notes'] ?? null,
                    'status' => 'pending',
                ]);

                foreach ($cart->items as $item) {
                    $product = Product::findOrFail($item->product_id);

                    $subtotal = $product->price * $item->quantity;

                    $order->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $item->quantity,
                        'unit_price' => $product->price,
                        'subtotal' => $subtotal,
                    ]);

                    Stock::where('product_id', $product->id)
                        ->decrement('quantity', $item->quantity);
                }

                $order->payment()->create([
                    'payment_method' => $data['payment_method'],
                    'amount' => $total,
                    'proof_image' => $proofPath,
                    'status' => 'pending',
                ]);

                $cart->items()->delete();

                return $order;
            });

        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('checkout.success', $order)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Menampilkan konfirmasi pesanan
    public function success(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load(['items.product', 'payment']);

        return view('checkout.success', compact('order'));
    }
}
