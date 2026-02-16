<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name("welcome");

Route::post("store-patient",[PatientController::class,"store"])->name("store.patient");



Route::get("signin",[AuthController::class,"login"])->name("login.user");
Route::post("login-user",[AuthController::class,"loginuser"])->name("login.store");
Route::get("logout",[AuthController::class,"logout"])->name("logout");


Route::get("register",[RegisterController::class,"register"])->name("register.user");
Route::post("store-register",[RegisterController::class,"store"])->name("register.store");
