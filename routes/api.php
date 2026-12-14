<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\EntitiesController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/activities', [ActivitiesController::class, 'index']);
    Route::post('/activities', [ActivitiesController::class, 'store']);
    Route::patch('/activities/{activity}', [ActivitiesController::class, 'update']);

    Route::get('/entities', [EntitiesController::class, 'index']);
});

