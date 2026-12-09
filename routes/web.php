<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/login', fn() => redirect()->route('home')->with('error', 'Для доступа к этой странице необходимо войти в аккаунт.'))->name('login');
Route::view('/catalog', 'show')->name('catalog');
Route::view('/show/1', 'show')->name('show.detail');
Route::view('/privacy', 'privacy')->name('privacy');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/callback', [OrderController::class, 'callback'])->name('callback.store');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [OrderController::class, 'profile'])->name('profile');
    Route::get('/admin', [OrderController::class, 'adminIndex'])->name('admin.index');
    Route::post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
});
