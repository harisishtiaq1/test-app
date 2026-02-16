<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){


    return view("patient.auth.login");
    }



    public function loginuser(Request $request){

    $credentials = $request->only("email","password");
    // dd($credentials);
    if(Auth::attempt($credentials)){

    return redirect()->route("welcome");

    }
    return back()->withErrors([
        "email" => "email does not match"
    ]);
    }
    public function logout(){

    Auth::logout();

    return redirect()->route("login.user");
    }
}
