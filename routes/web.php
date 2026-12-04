<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\StudentPortalController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::redirect('/pages', '/login');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('student')->name('student.')->group(function (): void {
    Route::get('/', StudentPortalController::class)
        ->defaults('screen', 'dashboard')
        ->name('dashboard');

    Route::get('/{screen}', StudentPortalController::class)
        ->whereIn('screen', [
            'learning',
            'catalogue',
            'course',
            'lesson',
            'quiz',
            'exams',
            'exam',
            'results',
            'progress',
            'resources',
            'payments',
            'profile',
            'onboarding',
        ])
        ->name('screen');
});
