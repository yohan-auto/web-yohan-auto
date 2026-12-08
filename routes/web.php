<?php

use Illuminate\Support\Facades\Route;
use App\Models\Mobil;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TestDriveController;

// Halaman Beranda
Route::get('/', function () {
    $mobils = Mobil::with(['brand', 'images'])
        ->where('status', 'tersedia')
        ->latest()
        ->take(3)
        ->get();

    return view('pages.home', compact('mobils'));
})->name('home');

// Halaman Katalog
Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog');

// Halaman Detail Mobil
Route::get('/mobil/{mobil}', [KatalogController::class, 'show'])
    ->name('mobil.show');

// Proses Booking Mobil
Route::post('/mobil/{mobil}/booking', [BookingController::class, 'store'])
    ->name('mobil.booking');

// Proses Test Drive
Route::post('/mobil/{mobil}/test-drive', [TestDriveController::class, 'store'])
    ->name('mobil.test-drive');

// Halaman Profil
Route::view('/profil', 'pages.profil')->name('profil');

// Halaman Kontak
Route::view('/kontak', 'pages.kontak')->name('kontak');
