<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Sessions + registers (admins and organisers)
    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{meetingSession}', [SessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{meetingSession}/register', [SessionController::class, 'register'])->name('sessions.register');
    Route::post('/sessions/{meetingSession}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
    Route::delete('/sessions/{meetingSession}', [SessionController::class, 'destroy'])->name('sessions.destroy');

    // Admin only: members, monthly report + push to iPerform, users
    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::post('/members/sync', [MemberController::class, 'sync'])->name('members.sync');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/push', [ReportController::class, 'push'])->name('reports.push');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
