<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\LeadController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\AttendanceController;
use App\Http\Controllers\Web\SalaryController;

// Root route - redirect based on auth status
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return redirect('/login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Categories CRUD
    Route::resource('categories', CategoryController::class)->except(['show']);
    
    // Leads CRUD
    Route::resource('leads', LeadController::class)->except(['show']);
    
    // Users CRUD
    Route::resource('users', UserController::class)->except(['show']);
    
    // Salaries CRUD
    Route::resource('salaries', SalaryController::class)->except(['show']);
    
    // Attendances CRUD
    Route::resource('attendances', AttendanceController::class)->except(['show']);
    Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn'])->name('attendances.checkin');
    Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.checkout');
});
