<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    // Menyimpan ulasan pelanggan
    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== 'selesai') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah pesanan selesai.');
        }

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $productExists = $order->items()
            ->where('product_id', $data['product_id'])
            ->exists();

        if (!$productExists) {
            abort(403);
        }

        $alreadyReviewed = Review::where('order_id', $order->id)
            ->where('product_id', $data['product_id'])
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Produk ini sudah diberi ulasan.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $data['product_id'],
            'order_id' => $order->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan berhasil dikirim.');
    }
}
