<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
Route::get('/absensi/riwayat', [AttendanceController::class, 'history'])->name('attendance.history');
Route::get('/api/employees/{id}', [AttendanceController::class, 'showEmployee'])->name('api.employees.show');
Route::post('/api/attendance', [AttendanceController::class, 'store'])->name('api.attendance.store');
