<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RekamMedisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/rekam-medis-publik', [RekamMedisController::class, 'publicIndex'])->name('public.rekam-medis');

Route::get('/profil', function () {
    return view('public.profile');
})->name('profile');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/rekam-medis/export-pdf', [RekamMedisController::class, 'exportPdf'])->name('rekam-medis.pdf');
    Route::resource('rekam-medis', RekamMedisController::class);
});