<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;

class OrderApiController extends Controller
{
    public function index(): JsonResponse
    {
        $orders = Order::with(['user:id,name,email', 'items.product:id,name,price', 'payment'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    public function show($id): JsonResponse
    {
        $order = Order::with(['user:id,name,email', 'items.product:id,name,price', 'payment'])
            ->find($id);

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