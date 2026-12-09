<?php
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('login');
});

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/guru', function () {
    return view('guru');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/detail-pplg', function () {
    return view('detail-pplg');
});

Route::get('/fasilitas', function () { return view('fasilitas'); });

Route::get('/tambah-guru', function () { return view('tambah-guru'); });

Route::get('/edit-profil', function () { return view('edit-profil'); });