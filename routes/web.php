<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PklPlacementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard/hubin', [DashboardController::class, 'hubin'])
        ->middleware('role:hubin')
        ->name('dashboard.hubin');

    Route::get('/dashboard/guru', [DashboardController::class, 'guru'])
        ->middleware('role:guru')
        ->name('dashboard.guru');

    Route::get('/dashboard/mentor', [DashboardController::class, 'mentor'])
        ->middleware('role:mentor')
        ->name('dashboard.mentor');

    Route::get('/dashboard/siswa', [DashboardController::class, 'siswa'])
        ->middleware('role:siswa')
        ->name('dashboard.siswa');


    /*
    |--------------------------------------------------------------------------
    | PEMETAAN PKL
    |--------------------------------------------------------------------------
    |
    | Index, create, store, edit, update, destroy
    | hanya untuk Hubin.
    |
    */

    Route::middleware('role:hubin')->group(function () {

        Route::get('/pkl-placements', [PklPlacementController::class, 'index'])
            ->name('pkl-placements.index');

        Route::get('/pkl-placements/create', [PklPlacementController::class, 'create'])
            ->name('pkl-placements.create');

        Route::post('/pkl-placements', [PklPlacementController::class, 'store'])
            ->name('pkl-placements.store');

        Route::get('/pkl-placements/{pklPlacement}/edit', [PklPlacementController::class, 'edit'])
            ->name('pkl-placements.edit');

        Route::put('/pkl-placements/{pklPlacement}', [PklPlacementController::class, 'update'])
            ->name('pkl-placements.update');

        Route::patch('/pkl-placements/{pklPlacement}', [PklPlacementController::class, 'update']);

        Route::delete('/pkl-placements/{pklPlacement}', [PklPlacementController::class, 'destroy'])
            ->name('pkl-placements.destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMETAAN
    |--------------------------------------------------------------------------
    |
    | Hubin boleh melihat semua.
    | Guru boleh melihat siswa yang menjadi tanggung jawabnya.
    |
    */

    Route::get('/pkl-placements/{pklPlacement}', [PklPlacementController::class, 'show'])
        ->name('pkl-placements.show');
});


require __DIR__.'/auth.php';