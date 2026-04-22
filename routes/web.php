<?php

use App\Http\Controllers\AuthController;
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

Route::controller(AuthController::class)->group(function () {
    #form 
    Route::get('/registerForm', 'registerForm')->name('register');
    Route::get('/loginForm', 'loginForm')->name('login');
    #action
    Route::post('/register', 'register')->name('create_register');
    Route::post('/login', 'login')->name('create_login');
    Route::post('/logout', 'logout')->name('create_logout');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    return view('admin.dashboard', compact('user'));
})->name('admin')->middleware('auth', 'role:admin'); // for role admin    

Route::get('/', function () {
    $user = auth()->user();
    return view('customer.homepage', compact('user'));
})->name('customer')->middleware('auth', 'role:customer'); // for role customer
