<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\DashboardController;

// Public frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
Route::get('/our-communities', [HomeController::class, 'ourCommunities'])->name('communities');
Route::get('/recently-completed-projects', [HomeController::class, 'recentlyCompletedProjects'])->name('recently.completed.projects');
Route::get('/contact-us', [HomeController::class, 'contactUs'])->name('contact');

// Admin panel
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

    });

// Breeze authentication routes
require __DIR__.'/auth.php';