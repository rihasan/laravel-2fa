<?php

use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/',function(){
    return view('welcome');
});

// // Conditional page load to home or login skipping the welcome page
// Route::get('/', function () {
//     return auth()->check()
//         ? redirect()->route('home')
//         : redirect()->route('login');
// });


Route::middleware(['auth'])->group(function () {
    Route::get('/2fa/setup', [TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::get('/2fa/disable', [TwoFactorController::class, 'showDisableForm'])->name('2fa.disable.form');
    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
});

Route::middleware(['auth', '2fa'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::post('/2fa', function () {
        return redirect()->intended('/home');
    })->name('2fa');
});