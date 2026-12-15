<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $users = User::all();
        $products = Product::where('is_active', 1)->get();

        return view('orders.create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'shipping_address' => 'required',
            'shipping_method' => 'required',
            'payment_method' => 'required',
            'notes' => 'nullable',
        ]);

        $order = DB::transaction(function () use ($data) {

            $product = Product::where('is_active', 1)
                ->findOrFail($data['product_id']);

            $stock = Stock::where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (!$stock || $data['quantity'] > $stock->quantity) {
                $available = $stock ? $stock->quantity : 0;

                throw new \RuntimeException(
                    "Stok {$product->name} hanya tersisa {$available}."
                );
            }

            $total = $product->price * $data['quantity'];

            $order = Order::create([
                'user_id' => $data['user_id'],
                'order_code' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
                'total_amount' => $total,
                'shipping_address' => $data['shipping_address'],
                'shipping_method' => $data['shipping_method'],
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price,
                'subtotal' => $total,
            ]);

            $order->payment()->create([
                'payment_method' => $data['payment_method'],
                'amount' => $total,
                'status' => 'pending',
            ]);

            $stock->decrement('quantity', $data['quantity']);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'payment']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $statuses = ['pending', 'diproses', 'dikirim', 'selesai'];

        return view('orders.edit', compact('order', 'statuses'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'shipping_address' => 'required',
            'shipping_method' => 'required',
            'payment_method' => 'required',
            'status' => 'required|in:pending,diproses,dikirim,selesai',
            'tracking_number' => 'nullable',
            'notes' => 'nullable',
        ]);

        $order->update($data);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->route('orders.index')
                ->with('error', 'Hanya pesanan pending yang boleh dihapus.');
        }

        DB::transaction(function () use ($order) {

            $order->load('items');

            foreach ($order->items as $item) {
                $stock = Stock::where('product_id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($stock) {
                    $stock->increment('quantity', $item->quantity);
                }
            }

            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus dan stok dikembalikan.');
    }
}
