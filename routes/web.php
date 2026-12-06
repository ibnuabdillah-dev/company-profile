<?php

use Illuminate\Support\Facades\Route;
use App\Models\Service;
use App\Models\CompanyProfile;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminGalleryController;


// =====================================
// PUBLIC WEBSITE
// =====================================

// HOME
Route::get('/', function () {
    $services = Service::whereIn('slug', [
        'hri-cv',
        'hri-job',
        'hri-company'
    ])
        ->orderByRaw(
            "FIELD(slug, 'hri-cv', 'hri-job', 'hri-company')"
        )
        ->get();

    return view('home.index', compact('services'));
})->name('home');


// ABOUT
Route::get('/about', function () {
    $profile = CompanyProfile::first();

    return view('about.index', compact('profile'));
})->name('about');


// SERVICES
Route::get('/services', [
    ServiceController::class,
    'index'
])->name('services.index');

Route::get('/services/{service:slug}', [
    ServiceController::class,
    'show'
])->name('services.show');


// CONTACT
Route::view('/contact', 'contact.index')
    ->name('contact');

Route::post('/contact', [
    ContactController::class,
    'send'
])->name('contact.send');


// =====================================
// ADMIN AUTHENTICATION
// =====================================

// LOGIN PAGE
Route::get('/admin/login', [
    AuthController::class,
    'showLogin'
])->name('admin.login');

// PROCESS LOGIN
Route::post('/admin/login', [
    AuthController::class,
    'login'
])->name('admin.login.process');


// =====================================
// ADMIN AREA (PROTECTED)
// =====================================

Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/', [
            DashboardController::class,
            'index'
        ])->name('dashboard');


        // =================================
        // ARTIKEL / BERITA
        // =================================

        Route::resource('articles', ArticleController::class);


        // =================================
        // PROFIL PERUSAHAAN
        // =================================

        Route::get('/company-profile', [
            CompanyProfileController::class,
            'edit'
        ])->name('company-profile.edit');

        Route::put('/company-profile', [
            CompanyProfileController::class,
            'update'
        ])->name('company-profile.update');


        // =================================
        // PRODUK / LAYANAN
        // =================================

        Route::resource('products', AdminServiceController::class)
            ->except(['show']);


        // =================================
        // GALERI
        // =================================

        Route::resource('galleries', AdminGalleryController::class);


        // =================================
        // LAPORAN PDF
        // =================================

        Route::get('/reports', [
            AdminReportController::class,
            'index'
        ])->name('reports.index');

        Route::get('/reports/export', [
            AdminReportController::class,
            'exportPdf'
        ])->name('reports.export');


        // =================================
        // LOGOUT
        // =================================

        Route::post('/logout', [
            AuthController::class,
            'logout'
        ])->name('logout');

    });