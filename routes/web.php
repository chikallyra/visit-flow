<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\EntitiesController;


Route::get('/', [AuthController::class, 'index'])->name('index');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Route::middleware('auth')->group(function () {
//     Route::get('/visits', [VisitController::class, 'index'])
//         ->name('visits.index');

//     Route::get('/visits/create', [VisitController::class, 'create'])
//         ->name('visits.create');

//     Route::post('/visits', [VisitController::class, 'store'])
//         ->name('visits.store');

//     Route::get('/visits/{visit}', [VisitController::class, 'show'])
//         ->name('visits.show');

//     Route::patch('/visits/{visit}', [VisitController::class, 'update'])
//         ->name('visits.update');
// });

Route::middleware('auth')->group(function () {
    Route::get('/visits', [VisitController::class, 'index'])
        ->name('visits.index');

    Route::get('/visits/create', [VisitController::class, 'create'])
        ->name('visits.create');

    Route::get('/visits/{visit}', [VisitController::class, 'show'])
        ->name('visits.show');
});
