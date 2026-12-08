<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Accueil : catalogue des hôtels
Route::get('/', [HotelController::class, 'index'])->name('hotels.index');

// Mini-API JSON : recherche d'hôtels (consommée en AJAX par jQuery)
Route::get('/api/hotels', [HotelController::class, 'search'])->name('api.hotels');

// Réservation
Route::get('/reserver/{hotel?}', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reserver', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/confirmation/{reservation}', [ReservationController::class, 'confirmation'])->name('reservations.confirmation');

// Administration
Route::get('/admin/reservations', [AdminController::class, 'index'])->name('admin.reservations.index');
Route::delete('/admin/reservations/{reservation}', [AdminController::class, 'destroy'])->name('admin.reservations.destroy');
