<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with([
            'user:id,name,email',
            'items.product:id,name,price',
            'payment'
        ])->latest();

        // Admin dapat melihat semua pesanan.
        // Customer hanya dapat melihat pesanannya sendiri.
        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get(),
        ]);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $query = Order::with([
            'user:id,name,email',
            'items.product:id,name,price',
            'payment'
        ]);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        $order = $query->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }
}
