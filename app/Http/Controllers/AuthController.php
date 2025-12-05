<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/admin/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $admin = Admin::where('email', $credentials['email'])->first();

        if (!$admin) {
            return back()->withErrors([
                'email' => 'Admin tidak ditemukan.',
            ])->onlyInput('email');
        }

        if (!Hash::check($credentials['password'], $admin->password)) {
            return back()->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])->onlyInput('email');
        }

        if (!$admin->is_active) {
            return back()->withErrors([
                'email' => 'Akun admin ini tidak aktif.',
            ])->onlyInput('email');
        }

        Auth::guard('admin')->login($admin);
        $admin->update(['last_login' => now()]);

        return redirect('/admin/dashboard')->with('success', 'Login berhasil!');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/admin/login')->with('success', 'Logout berhasil!');
    }
}
