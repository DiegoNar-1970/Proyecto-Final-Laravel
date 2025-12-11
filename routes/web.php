<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PublicDoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminDoctorController;
use App\Http\Controllers\AdminCalendarController;

// --- ZONA PÚBLICA (Cualquiera puede entrar) ---

// 1. Inicio
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// 2. Perfil del Médico
Route::get('/doctors/{doctor}', [PublicDoctorController::class, 'show'])->name('doctors.show');

// 3. Formulario de Reserva
Route::get('/appointments/new', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

// 4. PANTALLA DE ÉXITO (¡Esta es la que seguramente faltaba!)
Route::get('/appointments/success', [AppointmentController::class, 'success'])->name('appointments.success');


// --- ZONA PRIVADA (Solo Administrador) ---
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    // 1. Dashboard (Menú Principal)
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // 2. Gestión de Citas
    Route::get('/admin/appointments', [AppointmentController::class, 'index'])->name('admin.appointments');
    Route::post('/appointments/{appointment}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::post('/appointments/{appointment}/reject', [AppointmentController::class, 'reject'])->name('appointments.reject');

    // 3. Gestión de Médicos
Route::resource('/admin/doctors', AdminDoctorController::class)
        ->names('doctors') 
        ->parameters(['doctors' => 'doctor']);
    
    // 4. Calendario Admin
    Route::get('/calendar', [AdminCalendarController::class, 'index'])->name('admin.calendar');
});