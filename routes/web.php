<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/mobil/{mobil}', [FrontendController::class, 'show'])->name('mobil.show');
Route::post('/booking', [FrontendController::class, 'booking'])->name('booking.store');
Route::post('/test-drive', [FrontendController::class, 'testDrive'])->name('test-drive.store');
