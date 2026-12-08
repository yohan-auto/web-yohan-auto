<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TestDriveController;

Route::view('/', 'pages.home')->name('home');

Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog');

// Halaman detail mobil
Route::get('/mobil/{mobil}', [KatalogController::class, 'show'])
    ->name('mobil.show');

// Proses Booking Mobil
Route::post('/mobil/{mobil}/booking', [BookingController::class, 'store'])
    ->name('mobil.booking');

// Proses Test Drive
Route::post('/mobil/{mobil}/test-drive', [TestDriveController::class, 'store'])
    ->name('mobil.test-drive');

Route::view('/profil', 'pages.profil')->name('profil');

Route::view('/kontak', 'pages.kontak')->name('kontak');
