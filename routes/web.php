<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Frontend\CareerApplicationController;
use App\Http\Controllers\Admin\CareerApplicationsController;


Route::middleware('auth')->group(function () {

    // Profile page
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Update profile information
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Update password
    Route::put('/password', [ProfileController::class, 'updatePassword'])
        ->name('password.update');

    // Delete account
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});
// Public frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'aboutUs'])->name('about');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
Route::get('/blogs', [HomeController::class, 'blogs'])->name('blogs');
Route::get('/leadership_board', [HomeController::class, 'leadershipBoard'])->name('leadership.board');
Route::get('/contact-us', [HomeController::class, 'contactUs'])->name('contact-us');
Route::get('/emi-calculator', [HomeController::class, 'emicalculator'])->name('emi.calculator');
Route::get('/rera', [HomeController::class, 'rera'])->name('rera');
Route::get('/terms-and-conditions', [HomeController::class, 'termsandconditions'])->name('terms-and-conditions');
Route::get('/Privacy-Policy', [HomeController::class, 'Privacypolicy'])->name('Privacy-Policy');
Route::get('/disclaimer', [HomeController::class, 'disclaimer'])->name('disclaimer');
Route::get('/careers', [HomeController::class, 'careers'])->name('careers');
Route::get('/career/{slug}', [HomeController::class, 'careerDetails'])
    ->name('career.details');
Route::post('/apply-job', [CareerApplicationController::class, 'apply'])
    ->middleware('throttle:5,1')
    ->name('career.apply');


// Admin panel
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');
        Route::resource('careers', CareerController::class);
        // Career image upload
        Route::post('/careers/editor-image', [
            CareerController::class,
            'uploadEditorImage'
        ])->name('careers.editor-image');
        // Career Applications
Route::get(
    '/career-applications',
    [CareerApplicationsController::class, 'index']
)->name('career-applications.index');

Route::get(
    '/career-applications/{application}/download-cv',
    [CareerApplicationsController::class, 'downloadCv']
)->name('career-applications.download');

Route::delete(
    '/career-applications/{application}',
    [CareerApplicationsController::class, 'destroy']
)->name('career-applications.destroy');

    });



// Breeze authentication routes
require __DIR__ . '/auth.php';
