<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // show login form
    public function loginForm()
    {
        return view('Auth.login');
    }

    // show register form
    public function registerForm()
    {
        return view('Auth.register');
    }

    //create register function
    public function register(Request $request)
    {
        $input = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6'
        ]);

        $input['password'] = Hash::make($input['password']);

        User::create($input);

        return redirect()->route('login')->with('msg', 'Register Success');
    }

    //Login   
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6'
        ]);

        // if credentials match, create session and redirect based on role
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin');
            }

            return redirect()->route('customer');
        }

        // login failed — go back with error
        return back()->withErrors([
            'email' => 'Email or password incorrect.',
        ])->onlyInput('email');
    }

    //logout
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login')->with('msg', 'Logout Success');
    }
}
