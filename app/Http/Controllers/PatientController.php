<?php
namespace App\Http\Controllers;

use App\Models\PatientInfo;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function store(Request $request){

    // dd($request->all());

    $patient = new PatientInfo();
    $patient->full_name = $request->input("full_name");
    $patient->email = $request->input("email");
    $patient->full_name = $request->input("full_name");
    $patient->full_name = $request->input("full_name");
    $patient->full_name = $request->input("full_name");
    $patient->full_name = $request->input("full_name");
    $patient->full_name = $request->input("full_name");


    $patient->save();
    }
}
