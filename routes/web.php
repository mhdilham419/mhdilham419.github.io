<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/paket-wisata', [PackageController::class, 'index'])->name('packages.index');
Route::get('/paket-wisata/{slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/rental-mobil', [RentalController::class, 'index'])->name('rentals.index');
Route::get('/glamping', [HomeController::class, 'glamping'])->name('glamping.index');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/booking/whatsapp', [BookingController::class, 'redirectToWhatsApp'])->name('booking.whatsapp');
