<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return Auth::user()->role === 'admin'
                ? redirect()->route('products.index')
                : redirect()->route('home');
        }

        return back()->withErrors(['email'=>'Email atau password salah']);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.show');
    }

    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request){
        $data = $request->validate([
            'nama'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6|confirmed',
            'role'=>'required|in:admin,customer'
        ]);

        $user = User::create([
            'nama'=>$data['nama'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'role'=>$data['role']
        ]);

        Auth::login($user);

        return $user->role === 'admin'
            ? redirect()->route('products.index')
            : redirect()->route('home');
    }
}
