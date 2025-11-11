<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController; // <-- Use ResumeController
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (NO Login Required)
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login Page
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Public Resume View (e.g., /resume/1)
Route::get('/resume/{resume}', [ResumeController::class, 'show'])->name('resume.show');


/*
|--------------------------------------------------------------------------
| Private Routes (Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // ✅ RENAMED ROUTE
    // Dashboard: resume/index.blade.php
    Route::get('/dashboard', [ResumeController::class, 'index'])->name('resume.index');

    // ✅ RENAMED ROUTE
    // Edit Form (GET)
    Route::get('/edit-resume', [ResumeController::class, 'edit'])->name('resume.edit');

    // ✅ RENAMED ROUTE
    // Update Action (POST)
    Route::post('/edit-resume', [ResumeController::class, 'update'])->name('resume.update');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
