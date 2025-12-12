<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function welcome(){
        return view('welcome');
    }
    public function index(){
        return view('products.index');
    }
    public function register(Request $request){
        return view('auth.register');
    }
    public function registersave(Request $request){

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }
    public function login(Request $request){
        return view('auth.login');
    }
   public function loginpost(Request $request)
    {
        $credentials = $request->validate([
            'email'     => 'required|email',
            'password'  => 'required'
        ]);

        if (Auth::attempt($credentials)) {
           
            return redirect()->route('home');
        }

    }

public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('welcome');
    }

 }

