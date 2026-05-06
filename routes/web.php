<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EkstrakurikulerController;

Route::get('/ekstra', [EkstrakurikulerController::class, 'index']);
Route::get('/ekstra/create', [EkstrakurikulerController::class, 'create']);
Route::post('/ekstra', [EkstrakurikulerController::class, 'store']);
Route::get('/ekstra/{id}/edit', [EkstrakurikulerController::class, 'edit']);
Route::put('/ekstra/{id}', [EkstrakurikulerController::class, 'update']);
Route::delete('/ekstra/{id}', [EkstrakurikulerController::class, 'destroy']);