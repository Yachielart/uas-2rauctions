<?php

use Illuminate\Support\Facades\Route;

// ================= HALAMAN FRONTEND =================
Route::get('/', function () {
    return view('frontend.index');
})->name('home');

Route::get('/about', function () {
    return view('frontend.about');
})->name('about');

Route::get('/ikut', function () {
    return view('frontend.caraikut');
})->name('caraikut');

Route::get('/contact', function () {
    return view('frontend.contact');
})->name('contact');

Route::get('/lelangsaya', function () {
    return view('frontend.lelangsaya');
})->name('lelang.saya');


// ================= HALAMAN ADMIN =================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    Route::get('/user', fn() => view('admin.user.index'))->name('user.index');
    Route::get('/barang', fn() => view('admin.barang.index'))->name('barang.index');
    Route::get('/pemenang', fn() => view('admin.pemenang.index'))->name('pemenang.index');
    Route::get('/kontak', fn() => view('admin.contact.index'))->name('contact.index');
});

// Alias agar bisa diakses langsung tanpa /admin (opsional)
Route::get('/dashboard', fn() => view('admin.dashboard'));
Route::get('/user', fn() => view('admin.user.index'));
Route::get('/barang', fn() => view('admin.barang.index'));
Route::get('/pemenang', fn() => view('admin.pemenang.index'));
Route::get('/kontak', fn() => view('admin.contact.index'));