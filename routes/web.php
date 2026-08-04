<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\JournalController;

Route::get('/', function () {
    return view('welcome');
});

// Route Buat Modul Siswa (Absensi, Logbook, & Jurnal Harian)
Route::resource('attendances', AttendanceController::class);
Route::resource('logbooks', LogbookController::class);
Route::resource('journals', JournalController::class);