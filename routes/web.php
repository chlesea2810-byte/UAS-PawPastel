<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\HewanPeliharaanController;
use App\Http\Controllers\InfoKontenController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Tanpa Login)
Route::get('/', [HewanPeliharaanController::class, 'home'])->name('home');
Route::get('/hewan', [HewanPeliharaanController::class, 'katalog'])->name('hewan.katalog');
Route::get('/hewan/{hewan}', [HewanPeliharaanController::class, 'detail'])->name('hewan.detail');
Route::get('/dashboard', [HewanPeliharaanController::class, 'publicDashboard'])->name('dashboard');
Route::get('/profile', [InfoKontenController::class, 'publicProfile'])->name('profile');
Route::get('/about', [InfoKontenController::class, 'publicAbout'])->name('about');

// Login & Logout
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Halaman Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/home', [HewanPeliharaanController::class, 'adminHome'])->name('admin.home');
    Route::get('/hewan/export-pdf', [HewanPeliharaanController::class, 'exportPdf'])->name('hewan.pdf');
    Route::resource('hewan', HewanPeliharaanController::class);
    Route::resource('konten', InfoKontenController::class)->except(['show']);
});