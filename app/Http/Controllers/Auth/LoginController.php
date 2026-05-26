<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Staff Login Form dikhane ke liye
     */
    public function showLoginForm()
    {
        return view('auth.login'); // Ensure karein resources/views/auth/login.blade.php bani ho
    }

    /**
     * Login request handle karne ke liye
     */
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Admin ho ya Staff, dono ko isi route par bhejein
        return redirect()->intended('/admin/all-cases');
    }

    return back()->withErrors(['email' => 'Login Failed!']);
}

    /**
     * Logout karne ke liye
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}