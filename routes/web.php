<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/profil', [LandingController::class, 'profile'])->name('landing.profile');
// Route::get('/pengumuman', [LandingController::class, 'announcements'])->name('landing.announcements');
Route::get('/berita', [LandingController::class, 'news'])->name('landing.news');
Route::get('/berita/{slug}', [LandingController::class, 'show'])->name('landing.news.show');
Route::get('/galeri', [LandingController::class, 'gallery'])->name('landing.gallery');
Route::get('/kontak', [LandingController::class, 'contact'])->name('landing.contact');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);

    // School Profile
    Route::get('/school-profile', [\App\Http\Controllers\Admin\SchoolProfileController::class, 'edit'])->name('school-profile.edit');
    Route::put('/school-profile', [\App\Http\Controllers\Admin\SchoolProfileController::class, 'update'])->name('school-profile.update');

    // School Leaders
    Route::resource('school-leaders', \App\Http\Controllers\Admin\SchoolLeaderController::class)->only(['store', 'update', 'destroy']);

    // Media Gallery
    Route::resource('media-galleries', \App\Http\Controllers\Admin\MediaGalleryController::class);

    // School Contact
    Route::get('/contact', [\App\Http\Controllers\Admin\ContactController::class, 'edit'])->name('contact.edit');
    Route::put('/contact', [\App\Http\Controllers\Admin\ContactController::class, 'update'])->name('contact.update');

    // Landing Page Settings
    Route::get('/landing-settings', [\App\Http\Controllers\Admin\LandingSettingController::class, 'edit'])->name('landing-settings.edit');
    Route::put('/landing-settings', [\App\Http\Controllers\Admin\LandingSettingController::class, 'update'])->name('landing-settings.update');

    // Carousels
    Route::resource('carousels', \App\Http\Controllers\Admin\CarouselController::class);

    // Featured Programs
    Route::resource('featured-programs', \App\Http\Controllers\Admin\FeaturedProgramController::class)->names('featured-programs');
    
    // Portal Layanan
    Route::resource('portals', \App\Http\Controllers\Admin\PortalController::class)->except(['index', 'show']);
});
