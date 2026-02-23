<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Show Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'is_active' => true
        ]);

        return redirect()->route('login')->with('success','Account created');
    }

    // Login
    public function login(Request $request)
    {    print_r($request->all());
        if (Auth::guard('admin')->attempt($request->only('email','password'))) {
             
            if (!Auth::guard('admin')->user()->is_active) {
                 dd($request->all());
                Auth::guard('admin')->logout();
                return back()->withErrors(['Account inactive']);
            }
             //dd($request->all());

            return redirect()->route('admin.dashboard');
        }
// echo "hello";
// dd($request->all());
        return back()->withErrors(['Invalid credentials']);
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}