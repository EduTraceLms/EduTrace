<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;

Route::get('/schools', [SchoolController::class, 'index']);   // Get all schools
Route::post('/schools', [SchoolController::class, 'store']);  // Create new school
Route::get('/schools/{id}', [SchoolController::class, 'show']); // Get single school
Route::put('/schools/{id}', [SchoolController::class, 'update']); // Update school
Route::delete('/schools/{id}', [SchoolController::class, 'destroy']); // Delete school
