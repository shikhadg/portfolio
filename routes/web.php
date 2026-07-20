<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

/*
|--------------------------------------------------------------------------
| Admin dashboard (session password gate)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'show'])->name('admin.login');
    Route::post('login', [AuthController::class, 'login'])->name('admin.login.attempt');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('messages', [MessageController::class, 'index'])->name('admin.messages');
        Route::patch('messages/{message}/read', [MessageController::class, 'toggleRead'])->name('admin.messages.read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('admin.messages.destroy');
    });
});
