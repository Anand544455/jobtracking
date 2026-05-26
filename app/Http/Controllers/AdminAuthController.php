<?php

namespace App\Http\Controllers;
use App\Models\User; // <--- Yeh top par hona chahiye
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash; 

class AdminAuthController extends Controller
{
   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

   
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Check karein ki kya user Admin hai (agar aapne role column banaya hai)
        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.all_cases'); // Master layout wala view
        }
        
        return redirect()->intended('/admin/all-cases');
    }

    return back()->withErrors(['email' => 'Invalid email or password.']);
}
}