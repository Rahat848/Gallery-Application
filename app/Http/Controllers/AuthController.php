<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ------------------------
    // Show Register Form
    // ------------------------
    public function showRegister()
    {
        return view('auth.register');
    }

    // ------------------------
    // Handle Register Submit
    // ------------------------
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6|confirmed', // password_confirmation এর জন্য
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'user',
            'status'=>'active',
            'is_public'=>true
        ]);

        return redirect()->route('login')->with('success','Registration successful. Please login.');
    }

    // ------------------------
    // Show Login Form
    // ------------------------
    public function showLogin()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }

    // ------------------------
    // Handle Login Submit
    // ------------------------
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

        if(Auth::attempt($request->only('email','password'))){
            return redirect()->route('home');
        }

        return back()->with('error','Invalid credentials');
    }

    // ------------------------
    // Logout
    // ------------------------
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
