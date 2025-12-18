<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ReportTypeController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;

// Басты бет
Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/participants/pdf', [ParticipantController::class, 'exportPdf'])->name('participants.pdf');

// CRUD маршруты
Route::resource('participants', ParticipantController::class);
Route::resource('reports', ReportController::class);
Route::resource('sections', SectionController::class);
Route::resource('cities', CityController::class);
Route::resource('report-types', ReportTypeController::class);
Route::resource('hotels', HotelController::class);
Route::resource('payments', PaymentController::class);
Route::resource('reservations', ReservationController::class);
