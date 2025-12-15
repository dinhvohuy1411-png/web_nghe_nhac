<?php

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\SongController;
use App\Http\Controllers\Admin\PlaylistController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\VipController;
use App\Http\Controllers\User\PaymentController;
//home
Route::get('/', [HomeController::class, 'index'])->name('home');
//login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
//register
Route::get('/register', [RegisterController::class, 'index'])->name('user.register');
Route::post('/register', [RegisterController::class, 'register'])->name('user.register.post');
//forgot password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
//vip
Route::get('/vip', [VipController::class, 'index'])
    ->name('user.vip');
//payment
Route::middleware('auth')->group(function () {
    Route::get('/payment', [PaymentController::class, 'index'])
        ->name('user.payment');
});
//admin
Route::prefix('app')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('songs', SongController::class);
    Route::resource('albums', AlbumController::class);  
    Route::resource('playlists', PlaylistController::class);
});