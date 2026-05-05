<?php

use App\Http\Controllers\DoctorController;
use Illuminate\Support\Facades\Route;

// Doctor routes
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
Route::get('/doctors/{id}', [DoctorController::class, 'show'])->name('doctors.show');
Route::get('/doctors/{id}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
Route::put('/doctors/{id}', [DoctorController::class, 'update'])->name('doctors.update');
Route::delete('/doctors/{id}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
Route::get('/doctors/search', [DoctorController::class, 'search'])->name('doctors.search');
Route::get('/doctors/autocomplete', [DoctorController::class, 'autocomplete'])->name('doctors.autocomplete');
Route::post('/doctors/import', [DoctorController::class, 'import'])->name('doctors.import');
Route::get('/doctors/template', [DoctorController::class, 'template'])->name('doctors.template');
Route::get('/doctors/export', [DoctorController::class, 'export'])->name('doctors.export');
