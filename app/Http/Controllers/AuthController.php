<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            // Login berhasil
            return response()->json([
                'success' => true,
                'message' => 'Login berhasil'
            ]);
        }

        // Login gagal
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah'
        ], 401);
    }
}
