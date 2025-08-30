<?php

namespace App\Http\Controllers;

use session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{

   public function login(){
        return view('login');
   }
   public function signin(Request $request){

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
    ]);


    if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        $request->session()->regenerate();

        return view('home');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah!'
    ]);
}

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
