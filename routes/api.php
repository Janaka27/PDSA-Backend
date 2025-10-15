<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ReceptionistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Receptionist login
Route::get('/login',[ReceptionistController::class, 'login'])->name('login');

//Add new appointment
Route::post('/appointment',[AppointmentController::class,'store'])
    ->name('appointment.store');

//No of registered doctors
Route::get('/doctor/count', [DoctorController::class, 'doctorCount'])
    ->name('appointment.doctorCount');

//Show all doctors
Route::get('/doctors', [DoctorController::class, 'allDoctors'])
    ->name('appointment.allDoctors');

//show data of single doctor
Route::get('/doctors/{doctorID}', [DoctorController::class, 'show'])
    ->name('appointment.show');

//Change doctor status and reassigned patients to new doctor with same speciality
Route::put('/doctor/status/{doctorID}', [ReceptionistController::class, 'changeDoctorStatus'])
    ->name('appointment.changeDoctorStatus');

//Get all appointments of a specific doctor and put in to queue
Route::get('/appointment/show/{doctorID}', [AppointmentController::class, 'getQueue'])
    ->name('appointment.getQueue');

//Show appointment count of doctor
Route::get('/appointment/show/{doctorID}/count', [AppointmentController::class, 'queueSize'])
    ->name('appointment.queueSize');

//Show full estimated time for specific doctor
Route::get('/appointment/show/{doctorID}/time', [AppointmentController::class, 'estimatedTime'])
    ->name('appointment.estimatedTime');

//Change the status of appointment to 'served' when a doctor checks the patient
Route::get('/appointment/status/{doctorID}/{patientID}', [ReceptionistController::class, 'changeAppointmentStatus'])
    ->name('appointment.changeAppointmentStatus');


