<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ElectionController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/elections', [ElectionController::class, 'index']);
    Route::get('/elections/{election}', [ElectionController::class, 'show']);
    Route::post('/elections/{election}/register', [ElectionController::class, 'registerVoter']);
    Route::post('/elections/{election}/vote', [ElectionController::class, 'vote']);
    Route::get('/elections/{election}/has-voted', [ElectionController::class, 'hasVoted']);
    Route::get('/elections/{election}/results', [ElectionController::class, 'results']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/elections', [ElectionController::class, 'adminIndex']);
    Route::post('/admin/elections', [ElectionController::class, 'store']);
    Route::put('/admin/elections/{election}', [ElectionController::class, 'update']);
    Route::delete('/admin/elections/{election}', [ElectionController::class, 'destroy']);
    Route::post('/admin/elections/{election}/publish', [ElectionController::class, 'publish']);
});
