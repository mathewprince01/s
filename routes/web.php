<?php


use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index']);
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:Admin,Doctor'])->group(function(){
    Route::resource('doctor', DoctorController::class);

    Route::get('prescription_create', [PrescriptionController::class, 'create'])->name('prescription_create');
    Route::post('prescription_store', [PrescriptionController::class, 'store'])->name('prescription_store');
    Route::get('doctor_pdf', [DoctorController::class, 'doctorPdf'])->name('doctor_pdf');
});


Route::middleware(['auth', 'role:Admin,Doctor,Patient'])->group(function(){
    Route::get('appointment_index', [AppointmentController::class, 'index'])->name('appointment_index');
});

Route::middleware(['auth', 'role:Admin,Doctor,Patient'])->group(function(){
    Route::resource('patient', PatientController::class);

    Route::get('appointment_create', [AppointmentController::class, 'create'])->name('appointment_create');
    Route::post('appointment_store', [AppointmentController::class, 'store'])->name('appointment_store');
    Route::get('appointment_update', [AppointmentController::class, 'update'])->name('appointment_update');

    Route::get('prescription_index', [PrescriptionController::class, 'index'])->name('prescription_index');
    Route::get('payment', [PrescriptionController::class, 'payment'])->name('payment');
    Route::get('patient_pdf', [PrescriptionController::class, 'patientPdf']);
});

Route::middleware(['auth', 'role:Admin'])->group(function(){
    Route::get('excel', [AppointmentController::class, 'excel'])->name('excel');
    Route::get('revenue_report', [AppointmentController::class, 'revenueReport'])->name('revenue_report');
});
