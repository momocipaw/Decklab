<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes - Admin Only
|--------------------------------------------------------------------------
| Login hanya untuk admin. Register dihapus karena pengguna tidak perlu login.
*/

// No registration for public users
// Login is handled by Filament at /admin

// Logout route
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
