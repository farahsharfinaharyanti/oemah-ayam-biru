<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserApiController extends Controller
{
    public function index()
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'phone',
            'address',
            'role',
            'created_at'
        )->get();

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    public function show($id)
    {
        $user = User::select(
            'id',
            'name',
            'email',
            'phone',
            'address',
            'role',
            'created_at'
        )->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }
}