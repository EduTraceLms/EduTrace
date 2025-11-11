<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SchoolStandardController;
use App\Http\Controllers\SchoolSectionController;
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

    // School Standards API
    Route::get('/standards', [SchoolStandardController::class, 'index']);
    Route::post('/standards', [SchoolStandardController::class, 'store']);
    Route::get('/standards/{id}', [SchoolStandardController::class, 'show']);
    Route::put('/standards/{id}', [SchoolStandardController::class, 'update']);
    Route::delete('/standards/{id}', [SchoolStandardController::class, 'destroy']);
    Route::patch('/standards/{id}/toggle', [SchoolStandardController::class, 'toggle']);

    // School Sections API
    Route::get('/sections', [SchoolSectionController::class, 'index']);
    Route::post('/sections', [SchoolSectionController::class, 'store']);
    Route::get('/sections/{id}', [SchoolSectionController::class, 'show']);
    Route::put('/sections/{id}', [SchoolSectionController::class, 'update']);
    Route::delete('/sections/{id}', [SchoolSectionController::class, 'destroy']);
});

Route::get('/schools', function () {
    return view('schools.index');
});

// School Standards management page
Route::get('/standards', [SchoolStandardController::class, 'page'])->name('standards.page');

// School Sections management page
Route::get('/sections', [SchoolSectionController::class, 'page'])->name('sections.page');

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

Route::resource('AcademicYears', App\Http\Controllers\AcademicYearController::class);
Route::resource('UserTypes', App\Http\Controllers\UserTypeController::class);
Route::resource('Users', App\Http\Controllers\UserController::class);
// Yes, it is possible and correct to use Route::resource for AttendanceController.
// This will automatically register all the standard RESTful routes for attendance.
Route::resource('attendance', App\Http\Controllers\AttendanceController::class);

// If you want to add a custom route for storing a single student's attendance via AJAX (as in your JS):
Route::post('/attendance/store-single', [App\Http\Controllers\AttendanceController::class, 'storeSingle'])->name('attendance.storeSingle');
Route::post('/attendance/store-bulk', [App\Http\Controllers\AttendanceController::class, 'storeBulk'])->name('attendance.storeBulk');



// Show login form
// Show login form
Route::get('/Login', [App\Http\Controllers\LoginController::class, 'index'])->name('login');

// Handle login submission
Route::post('/Login', [App\Http\Controllers\LoginController::class, 'login'])->name('login.post');

Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

// Report Cards Routes
Route::resource('report-cards', App\Http\Controllers\ReportCardController::class);
Route::get('/report-cards/{reportCard}/print', [App\Http\Controllers\ReportCardController::class, 'print'])->name('report-cards.print');
Route::patch('/report-cards/{reportCard}/toggle-status', [App\Http\Controllers\ReportCardController::class, 'toggleStatus'])->name('report-cards.toggle-status');
Route::get('/report-cards/generate/form', [App\Http\Controllers\ReportCardController::class, 'generate'])->name('report-cards.generate');
