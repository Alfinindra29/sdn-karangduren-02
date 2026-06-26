<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [HomeController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/pengumuman', [HomeController::class, 'pengumuman'])->name('pengumuman');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [HomeController::class, 'storeKontak'])->name('kontak.store');

// Auth Routes (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login']);
});

// Admin Protected Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    
    // Kelola Profil
    Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
    Route::post('/profil', [AdminController::class, 'updateProfil'])->name('profil.update');
    
    // Kelola Berita
    Route::get('/berita', [AdminController::class, 'berita'])->name('berita.index');
    Route::get('/berita/create', [AdminController::class, 'createBerita'])->name('berita.create');
    Route::post('/berita', [AdminController::class, 'storeBerita'])->name('berita.store');
    Route::get('/berita/{id}/edit', [AdminController::class, 'editBerita'])->name('berita.edit');
    Route::put('/berita/{id}', [AdminController::class, 'updateBerita'])->name('berita.update');
    Route::delete('/berita/{id}', [AdminController::class, 'destroyBerita'])->name('berita.destroy');
    
    // Kelola Galeri
    Route::get('/galeri', [AdminController::class, 'galeri'])->name('galeri.index');
    Route::post('/galeri', [AdminController::class, 'storeGaleri'])->name('galeri.store');
    Route::put('/galeri/{id}', [AdminController::class, 'updateGaleri'])->name('galeri.update');
    Route::delete('/galeri/{id}', [AdminController::class, 'destroyGaleri'])->name('galeri.destroy');
    
    // Kelola Pengumuman
    Route::get('/pengumuman', [AdminController::class, 'pengumuman'])->name('pengumuman.index');
    Route::post('/pengumuman', [AdminController::class, 'storePengumuman'])->name('pengumuman.store');
    Route::put('/pengumuman/{id}', [AdminController::class, 'updatePengumuman'])->name('pengumuman.update');
    Route::delete('/pengumuman/{id}', [AdminController::class, 'destroyPengumuman'])->name('pengumuman.destroy');
    
    // Kelola Kontak (Pesan Masuk)
    Route::get('/kontak', [AdminController::class, 'kontak'])->name('kontak.index');
    Route::delete('/kontak/{id}', [AdminController::class, 'destroyKontak'])->name('kontak.destroy');
    
    // User Management (Super Admin only checks are inside controller methods)
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});
