<?php

use App\Http\Controllers\AdController;
use Illuminate\Support\Facades\Route;

Route::get('/ads', [AdController::class, 'index']);
Route::post('/ads', [AdController::class, 'store']);
Route::get('/ads/{ad}/scripts.js', [AdController::class, 'script']);
Route::get('/ads/{ad}', [AdController::class, 'show']);
Route::get('/ads/{ad}/code', [AdController::class, 'code']);
Route::delete('/ads/{ad}', [AdController::class, 'destroy']);
Route::post('/ads/{ad}/track', [AdController::class, 'track']);
