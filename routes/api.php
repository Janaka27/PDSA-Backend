<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ReceptionistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/login',[ReceptionistController::class, 'login'])->name('login');

Route::post('/appointment',[AppointmentController::class,'store'])
    ->name('appointment.store');

Route::get('/doctor/count', [DoctorController::class, 'doctorCount'])
    ->name('appointment.doctorCount');
Route::get('/doctors', [DoctorController::class, 'allDoctors'])
    ->name('appointment.allDoctors');
Route::get('/doctors/{doctorID}', [DoctorController::class, 'show'])
    ->name('appointment.show');



Route::get('/appointment/show/{doctorID}', [AppointmentController::class, 'getQueue'])
    ->name('appointment.getQueue');
Route::get('/appointment/show/{doctorID}/count', [AppointmentController::class, 'queueSize'])
    ->name('appointment.queueSize');
Route::get('/appointment/show/{doctorID}/time', [AppointmentController::class, 'estimatedTime'])
    ->name('appointment.estimatedTime');
