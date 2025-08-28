<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// School API Routes
Route::prefix('api')->group(function () {
    Route::get('/schools', [SchoolController::class, 'index']);
    Route::post('/schools', [SchoolController::class, 'store']);
    Route::get('/schools/{id}', [SchoolController::class, 'show']);
    Route::put('/schools/{id}', [SchoolController::class, 'update']);
    Route::delete('/schools/{id}', [SchoolController::class, 'destroy']);
    Route::get('/schools/search/{query}', [SchoolController::class, 'search']);
});


Route::get('/students', function () {
    return view('students.index');
});
Route::get('/schools', function () {
    return view('schools.index');
});

Route::resource('students', StudentController::class);
