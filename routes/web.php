<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TherapistController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AgendamentoController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('therapists', TherapistController::class);


    // Rotas para espaços
    Route::resource('rooms', RoomController::class)->middleware('auth');
    Route::middleware(['auth'])->group(function () {
        Route::resource('rooms', RoomController::class);
    });


    // Rotas para reservas
    Route::resource('reservations', ReservationController::class)->middleware('auth');
    Route::get('reservations/availability', [ReservationController::class, 'getAvailability'])->name('reservations.availability')->middleware('auth');
    Route::get('calendar', [ReservationController::class, 'calendar'])->name('reservations.calendar')->middleware('auth');
    Route::get('reservations/calendar-events', [ReservationController::class, 'getCalendarEvents'])->name('reservations.calendar-events')->middleware('auth');
    Route::resource('reservations', AgendamentoController::class);
});

// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

require __DIR__ . '/auth.php';

Route::get('/pato', function () {
    return view('pages.user-management');
});
