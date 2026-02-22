<?php

use App\Http\Controllers\SsoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Auth Server (SSO Provider)
|--------------------------------------------------------------------------
*/

// Token validation endpoint (called by client apps)
Route::post('/sso/validate', [SsoController::class, 'validateToken']);
