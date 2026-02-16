<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(){
    $genders = Gender::get();
    return view("patient.auth.register",compact("genders"));
    }

    public function store(Request $request){

    $user = new User();

    $user->name = $request->input("name");
    $user->email = $request->input("email");
    $user->gender_id = $request->input("gender");
    $user->password = $request->input("password");

    $user->save();

    return redirect()->route("welcome")->with("success","User Registered SUccessfully");
    }
}
