<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MonthlyController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/months');

// ログインしていない人だけが開ける画面
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::post('/demo-login', [AuthController::class, 'demo'])->name('demo.login');
});

// ログインしている人だけが開ける画面
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/months/{month?}', [MonthlyController::class, 'show'])
        ->where('month', '\d{4}-(0[1-9]|1[0-2])')
        ->name('months.show');

    Route::resource('transactions', TransactionController::class)
        ->except(['index', 'show']);
});
