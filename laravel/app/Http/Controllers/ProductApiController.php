<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    // GET seluruh produk
    public function index(): JsonResponse
    {
        $products = Product::with('stock')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data seluruh produk berhasil diambil.',
            'data' => $products,
        ], 200);
    }

    // GET produk berdasarkan ID
    public function show($id): JsonResponse
    {
        $product = Product::with('stock')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data' => $product,
        ], 200);
    }
}
