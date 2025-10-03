<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;


Route::get('/', function () {
    return view("welcome");
})->name('welcome');


// Register 
Route::get('/registerFormShow', function () {
    return view("RegisterForm");
})->name('showRegisterForm');

Route::post('/register' , [CustomerController::class, 'register'])->name('Customer Register');

// login
Route::get('/loginFormShow', function () {
    return view("LoginForm");
})->name('showLoginForm');

Route::post('/login' , [CustomerController::class, 'login'])->name('Customer Login');


//dashboard
Route::get('/dashboard', function () {
    return view("Dashboard");
})->name('showDashboard');


// logout 
Route::get('/logout', [CustomerController::class, 'logout'])->name('Customer Logout');