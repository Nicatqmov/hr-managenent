<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Candidate\ApplicationController;
use App\Http\Controllers\Candidate\DashboardController;
use App\Http\Controllers\Candidate\ProfileController;
use App\Http\Controllers\VacancyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('home'))->name('home');

Route::get('/jobs', [VacancyController::class, 'index'])->name('vacancies.index');
Route::get('/jobs/{vacancy:slug}', [VacancyController::class, 'show'])->name('vacancies.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Candidate Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', \App\Http\Middleware\EnsureCandidate::class])
    ->prefix('candidate')
    ->name('candidate.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/cv', [ProfileController::class, 'downloadCv'])->name('profile.download-cv');
        Route::delete('/profile/cv', [ProfileController::class, 'deleteCv'])->name('profile.delete-cv');

        Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
        Route::get('/apply/{vacancy:slug}', [ApplicationController::class, 'create'])->name('applications.create');
        Route::post('/apply/{vacancy:slug}', [ApplicationController::class, 'store'])->name('applications.store');
        Route::delete('/applications/{application}/withdraw', [ApplicationController::class, 'withdraw'])->name('applications.withdraw');
        Route::get('/applications/{application}/cv', [ApplicationController::class, 'downloadCv'])->name('applications.download-cv');
    });

/*
|--------------------------------------------------------------------------
| Admin Routes (outside Filament for specific actions)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/applications/{application}/cv', function (\App\Models\Application $application) {
            if (!\Illuminate\Support\Facades\Storage::disk('local')->exists($application->cv_path)) {
                abort(404, 'CV not found');
            }

            return \Illuminate\Support\Facades\Storage::disk('local')->download(
                $application->cv_path,
                $application->cv_original_name
            );
        })->name('applications.download-cv');
    });
