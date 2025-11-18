<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgendaController;

Route::middleware('api')->group(function () {

    // GET semua agenda
    Route::get('/agenda', [AgendaController::class, 'index']);

    // POST tambah agenda
    Route::post('/agenda', [AgendaController::class, 'store']);

    // GET detail agenda by ID
    Route::get('/agenda/{id}', [AgendaController::class, 'show']);

    // PUT update agenda
    Route::put('/agenda/{id}', [AgendaController::class, 'update']);

    // DELETE agenda
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy']);

});
