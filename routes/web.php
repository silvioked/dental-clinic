<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DentistController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\AppointmentController as UserAppointmentController;
use App\Http\Controllers\User\BookController;
use App\Http\Controllers\User\CancelController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role.user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/book', [BookController::class, 'index'])->name('book');
    Route::post('/book/step1', [BookController::class, 'step1'])->name('book.step1');
    Route::get('/book/step2', [BookController::class, 'step2'])->name('book.step2');
    Route::post('/book/confirm', [BookController::class, 'confirm'])->name('book.confirm');
    Route::get('/appointments', [UserAppointmentController::class, 'index'])->name('appointments');
    Route::post('/appointments/{appointment}/cancel', [CancelController::class, 'cancel'])->name('appointments.cancel');
});

Route::middleware(['auth', 'role.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments');
    Route::post('/appointments/action', [AdminAppointmentController::class, 'action'])->name('appointments.action');
    Route::get('/dentists', [DentistController::class, 'index'])->name('dentists');
    Route::post('/dentists', [DentistController::class, 'store'])->name('dentists.store');
    Route::get('/services', [ServiceController::class, 'index'])->name('services');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
    Route::post('/schedule', [ScheduleController::class, 'store'])->name('schedule.store');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
});
