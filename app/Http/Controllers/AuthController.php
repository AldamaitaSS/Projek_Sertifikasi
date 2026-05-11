<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function postlogin(Request $request)
    {
        $credentials = $request->only('username', 'password');

        // Handle AJAX
        if ($request->ajax() || $request->wantsJson()) {
            if (Auth::attempt($credentials)) {
                return response()->json([
                    'status'   => true,
                    'message'  => 'Login Berhasil',
                    'redirect' => url('/dashboard')
                ]);
            }
            return response()->json([
                'status'  => false,
                'message' => 'Username atau password salah'
            ]);
        }

        // Handle form biasa → INI YANG PENTING
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }

        return redirect('/login')->with('error', 'Username atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}