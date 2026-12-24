<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'role' => 'required|in:admin,petugas,peminjam',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        // Memeriksa email, password, dan hak akses
        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $credentials['role'],
        ], $remember)) {

            $request->session()->regenerate();

            // Mengarahkan pengguna sesuai hak akses
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if (Auth::user()->role === 'petugas') {
                return redirect()->route('petugas.dashboard');
            }

            if (Auth::user()->role === 'peminjam') {
                return redirect()->route('peminjam.dashboard');
            }
        }

        return back()
            ->withErrors([
                'login' => 'Email, password, atau hak akses tidak sesuai.',
            ])
            ->onlyInput('email', 'role');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil keluar dari sistem.');
    }
}