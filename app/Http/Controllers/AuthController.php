<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            if (auth()->user()->is_admin) {
                return redirect('/admin/dashboard');
            }
            Auth::logout();
            return back()->with('error', 'Anda bukan admin.');
        }

        return back()->with('error', 'Email atau password salah.');
    }
}
