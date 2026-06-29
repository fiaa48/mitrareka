<?php

use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEmployeeController;
use App\Http\Controllers\AdminNewsArticleController;
use App\Http\Controllers\AdminNewsCategoryController;
use App\Http\Controllers\AdminPortfolioProjectController;
use App\Http\Controllers\AdminServiceOfferingController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\SurveyServiceController;
use App\Models\PortfolioProject;
use App\Models\ServiceOffering;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('pages.home', [
    'latestNews' => app(PublicNewsController::class)->latestForHomepage(
        app(\App\Services\InfrastructureNewsService::class),
        app(\App\Services\IndonesianHolidayService::class)
    ),
]))->name('home');
Route::get('/tentang', fn () => view('pages.about'))->name('about');
Route::get('/layanan', fn () => view('pages.services', [
    'constructionServices' => ServiceOffering::query()
        ->where('is_published', true)
        ->where('type', 'construction')
        ->orderBy('sort_order')
        ->latest()
        ->get(),
    'nonConstructionServices' => ServiceOffering::query()
        ->where('is_published', true)
        ->where('type', 'non_construction')
        ->orderBy('sort_order')
        ->latest()
        ->get(),
]))->name('services');
Route::get('/layanan/jasa-survei', SurveyServiceController::class)->name('services.survey');
Route::get('/legalitas', fn () => view('pages.legalities'))->name('legalities');
Route::get('/portofolio', fn () => view('pages.portfolio', [
    'projects' => PortfolioProject::query()
        ->where('is_published', true)
        ->orderByDesc('is_featured')
        ->orderBy('sort_order')
        ->latest()
        ->get(),
]))->name('portfolio');
Route::get('/berita', [PublicNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{newsArticle:slug}', [PublicNewsController::class, 'show'])->name('news.show');
Route::get('/kontak', fn () => view('pages.contact'))->name('contact');
Route::post('/pesan-masuk', [ContactMessageController::class, 'store'])->name('contact-messages.store');
Route::patch('/pesan-masuk/{contactMessage}', [ContactMessageController::class, 'update'])->name('contact-messages.update');

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.store');

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::resource('/layanan', AdminServiceOfferingController::class)
        ->parameters(['layanan' => 'layanan'])
        ->except(['show']);
    Route::resource('/portfolio', AdminPortfolioProjectController::class)
        ->parameters(['portfolio' => 'portfolioProject'])
        ->except(['show']);
    Route::resource('/berita', AdminNewsArticleController::class)
        ->parameters(['berita' => 'beritum'])
        ->except(['show']);
    Route::resource('/kategori-berita', AdminNewsCategoryController::class)
        ->parameters(['kategori-berita' => 'category'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::get('/pengaturan', [AdminController::class, 'settings']);
    Route::get('/profil', [AdminController::class, 'profile']);
    Route::post('/profil', [AdminController::class, 'updateProfile']);
    Route::get('/pesan-masuk', [AdminController::class, 'inbox']);
    Route::post('/logout', [AdminController::class, 'logout']);
    Route::resource('/karyawan', AdminEmployeeController::class)
        ->parameters(['karyawan' => 'employee'])
        ->except(['show']);
    Route::get('/absensi', [AdminAttendanceController::class, 'index']);
    Route::post('/absensi/token', [AdminAttendanceController::class, 'refreshToken']);
});

Route::get('/absensi/login', [AttendanceController::class, 'showLogin'])->name('attendance.login');
Route::post('/absensi/login', [AttendanceController::class, 'login'])->name('attendance.login.store');

Route::middleware('employee.auth')->group(function () {
    Route::get('/absensi', [AttendanceController::class, 'show']);
    Route::post('/absensi', [AttendanceController::class, 'store']);
    Route::post('/absensi/logout', [AttendanceController::class, 'logout']);
});
