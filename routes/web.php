<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\SessionController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/public.php';

Route::redirect('/login', '/brdkfy6de4ijz1/login')->name('login');
Route::get('/register', [RegistrationController::class, 'create'])->name('register');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
Route::get('/forgot-password', [PasswordController::class, 'requestLink'])->name('password.request');
Route::post('/forgot-password', [PasswordController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password', [PasswordController::class, 'edit'])->name('password.reset');
Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:5,1')->name('password.update');

Route::prefix('brdkfy6de4ijz1')->name('admin.')->group(function (): void {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1')->name('authenticate');
    Route::post('/locale/{locale}', [SessionController::class, 'locale'])->whereIn('locale', ['fr', 'en'])->name('locale');

    Route::middleware(['auth', 'can:manage-admin'])->group(function (): void {
        Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
        Route::get('/account', [AdminController::class, 'account'])->name('account');
        Route::patch('/account', [AdminController::class, 'updateAccount'])->name('account.update');
        Route::get('/media/{file}', [AdminController::class, 'media'])->where('file', '[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)')->name('media');
        Route::get('/{section}/{record?}', [AdminController::class, 'index'])->whereIn('section', array_keys(config('admin.sections')))->whereNumber('record')->name('index');
        Route::post('/{section}', [AdminController::class, 'store'])->whereIn('section', ['role', 'user', 'pricing', 'category', 'product', 'service', 'post'])->name('store');
        Route::patch('/{section}/{record}', [AdminController::class, 'update'])->whereIn('section', ['role', 'user', 'pricing', 'category', 'product', 'service', 'post'])->whereNumber('record')->name('update');
        Route::delete('/{section}/{record}', [AdminController::class, 'destroy'])->whereIn('section', ['role', 'user', 'pricing', 'category', 'product', 'service', 'post'])->whereNumber('record')->name('destroy');
    });
});
