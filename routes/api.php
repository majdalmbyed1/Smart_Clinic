<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:patient')->group(function () {
        Route::get('/doctors', [PatientController::class, 'indexDoctors']);
        Route::post('/appointments', [PatientController::class, 'storeAppointment']);
        Route::get('/my-appointments', [PatientController::class, 'myAppointments']);
    });

    Route::middleware('role:doctor')->group(function () {
        Route::get('/doctor/today', [DoctorController::class, 'todayAppointments']);
        Route::patch('/appointments/{appointment}/status', [DoctorController::class, 'updateStatus']);
        Route::post('/appointments/{appointment}/notes', [DoctorController::class, 'storeNotes']);
    });
});
