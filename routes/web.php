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
});
