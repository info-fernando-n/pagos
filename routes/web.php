<?php

use App\Http\Controllers\CreditoHipotecarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PagoServicioController;
use App\Http\Controllers\ReportePdfController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard interactivo (Hipotecario + Agua, Enel, Metrogas, VTR, Claro)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:ver dashboard')
        ->name('dashboard');

    // CRUD Crédito Hipotecario (7 rutas RESTful web)
    Route::resource('hipotecario', CreditoHipotecarioController::class)
        ->middleware('permission:ver hipotecario');

    // CRUD Servicios Básicos (Agua, Enel, Metrogas, VTR, Telefonía Móvil Claro)
    Route::resource('servicios', PagoServicioController::class)
        ->middleware('permission:ver servicios');

    // Descarga de PDF
    Route::get('/reportes/pdf', [ReportePdfController::class, 'exportar'])
        ->middleware('permission:exportar pdf')
        ->name('reportes.pdf');

    // CRUD Usuarios y Roles (Solo Administrador)
    Route::resource('usuarios', UserRoleController::class)
        ->middleware('role:Administrador');
});
