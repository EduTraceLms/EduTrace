<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SidebarMenuController ;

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


Route::prefix('menus')->group(function () {
    Route::get('/', [SidebarMenuController ::class, 'index'])->name('menus.index');   // List all menus
    Route::get('/create', [SidebarMenuController ::class, 'create'])->name('menus.create'); // Show Add Menu form
    Route::post('/', [SidebarMenuController ::class, 'store'])->name('menus.store'); // Save menu
    Route::get('/{id}/edit', [SidebarMenuController ::class, 'edit'])->name('menus.edit'); // Edit form
    Route::put('/{id}', [SidebarMenuController ::class, 'update'])->name('menus.update'); // Update menu
    Route::delete('/{id}', [SidebarMenuController ::class, 'destroy'])->name('menus.destroy'); // Delete menu
});
Route::patch('/menus/{id}/toggle-status', [App\Http\Controllers\SidebarMenuController::class, 'toggleStatus'])->name('menus.toggleStatus');

