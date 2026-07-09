<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    // Dummy routes for testing menu active state
    Route::get('/import/flight/arrival', function () { return view('pages.dashboard'); })->name('import.flight.arrival');
    Route::get('/import/flight/manifest', function () { return view('pages.dashboard'); })->name('import.flight.manifest');

    Route::get('/eksport/booking/status', function () { return view('pages.dashboard'); })->name('eksport.booking.status');
    Route::get('/eksport/booking/acceptance', function () { return view('pages.dashboard'); })->name('eksport.booking.acceptance');
    Route::get('/eksport/booking/validation', function () { return view('pages.dashboard'); })->name('eksport.booking.validation');
    Route::get('/eksport/weighing', function () { return view('pages.dashboard'); })->name('eksport.weighing');

    // System Dummy Routes for UI Testing
    Route::get('/system/user/management', function () { return view('pages.dashboard'); })->name('system.user.management');
    Route::get('/system/user/profile', function () { return view('pages.dashboard'); })->name('system.user.profile');
    Route::get('/system/role/and/permission', function () { return view('pages.dashboard'); })->name('system.role.and.permission');
    Route::get('/system/menu/authorization', function () { return view('pages.dashboard'); })->name('system.menu.authorization');
});
