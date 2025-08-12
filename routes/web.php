<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Profile\ProfileController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/loginpage', [AuthController::class, 'userLogin'])->name('login');;
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'userRegister']);
    Route::post('/usercreate', [AuthController::class, 'userCreate']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboards', [DashboardController::class, 'index'])->name('dashboards.index');
    Route::resource('profiles', ProfileController::class);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboards.index')
        : redirect('/loginpage');
});



