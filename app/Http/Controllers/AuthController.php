<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan');
        }

        if ($user->password !== $request->password) {
            return back()->with('error', 'Password salah');
        }
        
        session([
            'is_admin' => true,
            'username' => $user->username
        ]);

        return redirect('/')->with('success', 'Login berhasil');
    }

    public function logout()
    {
        session()->forget(['is_admin', 'username']);
        return redirect('/')->with('success', 'Logout berhasil');
    }
}
