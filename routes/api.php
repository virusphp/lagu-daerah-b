<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LaguDaerahController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// get lagu daerah
Route::get('/lagu-daerah', [LaguDaerahController::class, 'index']);

// post lagu daerah
Route::post('/lagu-daerah', [LaguDaerahController::class, 'store']);

// get lagu daerah by id
Route::get('/lagu-daerah/{id}', [LaguDaerahController::class, 'show']);

// update lagu daerah
Route::put('/lagu-daerah/{id}', [LaguDaerahController::class, 'update']);

// delete lagu daerah
Route::delete('/lagu-daerah/{id}', [LaguDaerahController::class, 'destroy']);
