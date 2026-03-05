<?php

use Illuminate\Support\Facades\Route;

// --- Import Controllers: Authentication ---
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// --- Import Controllers: User/Participant Area ---
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\EventController as UserEventController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\RegistrationController; 
use App\Http\Controllers\User\ArticleController as UserArticleController;
use App\Http\Controllers\Member\MaterialController as MemberMaterialController;

// --- Import Controllers: Administrator Area ---
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\SpeakerController as AdminSpeakerController; // [BARU] Import Speaker Controller

/*
|--------------------------------------------------------------------------
| Web Routes - EMS (Event Management System)
|--------------------------------------------------------------------------
*/

/**
 * ==========================================
 * AREA PUBLIK (Bisa diakses tanpa login)
 * ==========================================
 */
Route::get('/', [HomeController::class, 'index'])->name('home');

// Event Publik
Route::get('/events', [UserEventController::class, 'index'])->name('user.events.index');
Route::get('/event/{id}', [UserEventController::class, 'show'])->name('event.show');

// [BARU] Route Kalender Jadwal
Route::get('/jadwal', [UserEventController::class, 'jadwal'])->name('user.events.jadwal');

// Artikel / Blog Publik
Route::prefix('articles')->name('articles.')->group(function () {
    Route::get('/', [UserArticleController::class, 'index'])->name('index');
    Route::get('/{article:slug}', [UserArticleController::class, 'show'])->name('show'); 
});


/**
 * ==========================================
 * AREA GUEST (Hanya untuk yang belum login)
 * ==========================================
 */
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});


/**
 * ==========================================
 * AREA TERPROTEKSI (Harus Login)
 * ==========================================
 */
Route::middleware('auth')->group(function () {

    // Global Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /* --- PESERTA / USER DASHBOARD --- */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    
    // Alur Pendaftaran & Pembayaran Event
    Route::post('/event/{id}/register', [RegistrationController::class, 'store'])->name('user.event.register');
    Route::get('/payment/{id}', [RegistrationController::class, 'showPayment'])->name('user.payment.show');
    Route::post('/payment/{id}/upload', [RegistrationController::class, 'uploadProof'])->name('user.payment.upload');

    // Akses Fasilitas (Materi & Tiket)
    Route::get('/materials/download/{material}', [MemberMaterialController::class, 'download'])->name('materials.download');
    Route::get('/ticket/{id}/download', [DashboardController::class, 'downloadTicket'])->name('user.ticket.download');


    /* --- ADMINISTRATOR CONTROL PANEL --- */
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard (Statistik)
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Manajemen Pendaftaran
        Route::resource('registrations', AdminRegistrationController::class)->only(['index', 'show', 'update']);

        // Manajemen Master Data (Event & Bank)
        Route::resource('events', AdminEventController::class);
        Route::resource('banks', BankAccountController::class);

        // PERBAIKAN: Manajemen Artikel (Memaksa Admin mencari berdasarkan Slug)
        Route::resource('articles', AdminArticleController::class)->parameters([
            'articles' => 'article:slug'
        ]);

        // Manajemen Materi Event
        Route::prefix('events/{event}')->name('materials.')->group(function () {
            Route::get('/materials', [AdminMaterialController::class, 'index'])->name('index');
            Route::post('/materials', [AdminMaterialController::class, 'store'])->name('store');
        });
        Route::delete('/materials/{material}', [AdminMaterialController::class, 'destroy'])->name('materials.destroy'); // Disesuaikan penamaannya agar rapi

        // --- [BARU] MANAJEMEN PEMBICARA (SPEAKER) ---
        Route::post('/events/{event}/speakers', [AdminSpeakerController::class, 'store'])->name('speakers.store');
        Route::delete('/speakers/{speaker}', [AdminSpeakerController::class, 'destroy'])->name('speakers.destroy');
    });

});