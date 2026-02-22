<?php

use App\Http\Controllers\SsoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Auth Server (SSO Provider)
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', [SsoController::class, 'home'])->name('home');

// SSO Authorization endpoint (client apps redirect here)
Route::get('/sso/authorize', [SsoController::class, 'authorize'])->name('sso.authorize');

// Authentication routes
Route::get('/login', [SsoController::class, 'showLoginForm'])->name('sso.login.form');
Route::post('/login', [SsoController::class, 'login'])->name('sso.login');
Route::get('/register', [SsoController::class, 'showRegisterForm'])->name('sso.register.form');
Route::post('/register', [SsoController::class, 'register'])->name('sso.register');
Route::post('/logout', [SsoController::class, 'logout'])->name('logout');
Route::get('/logout', [SsoController::class, 'logout'])->name('logout.get');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SsoController::class, 'dashboard'])->name('dashboard');
});
