<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AuthController;
use App\Models\Beranda;
use App\Models\Guru;
use App\Models\Profil;

// Halaman Awal (Pengunjung)
Route::get('/', function () {
    $beranda = Beranda::first();
    $gurus = Guru::all();
    $profil = Profil::first();
    return view('pengunjung', compact('beranda', 'gurus', 'profil'));
})->name('pengunjung');

// Rute Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Halaman Informasi Publik
Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

Route::get('/detail-pplg', function () {
    return view('detail-pplg');
});

Route::get('/fasilitas', function () {
    return view('fasilitas');
});

// Rute Khusus Admin (Harus Login)
Route::middleware('auth')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [BerandaController::class, 'index'])->name('beranda.index');

    // Edit Beranda
    Route::get('/edit-beranda', [BerandaController::class, 'edit'])->name('beranda.edit');
    Route::put('/edit-beranda', [BerandaController::class, 'update'])->name('beranda.update');

    // Kelola Guru
    Route::get('/tambah-guru', [GuruController::class, 'create'])->name('guru.create');
    Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::put('/guru/{id}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/guru/{id}', [GuruController::class, 'destroy'])->name('guru.destroy');

    // Kelola Profil
    Route::get('/tambah-profil', [ProfilController::class, 'create'])->name('profil.create');
    Route::post('/profil', [ProfilController::class, 'store'])->name('profil.store');
    Route::get('/profil/{id}/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/{id}', [ProfilController::class, 'update'])->name('profil.update');
    Route::delete('/profil/{id}', [ProfilController::class, 'destroy'])->name('profil.destroy');
});
