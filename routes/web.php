<?php

use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEmployeeController;
use App\Http\Controllers\AdminInventoryCategoryController;
use App\Http\Controllers\AdminInventoryItemController;
use App\Http\Controllers\AdminPortfolioProjectController;
use App\Http\Controllers\AdminServiceOfferingController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicInventoryController;
use App\Http\Controllers\SurveyServiceController;
use App\Models\PortfolioProject;
use App\Models\ServiceOffering;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', fn () => view('pages.home', [
    'latestNews' => app(PublicInventoryController::class)->latestForHomepage(),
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
Route::get('/legalitas', fn () => view('pages.legalities', [
    'serviceDocuments' => Schema::hasTable('service_offerings') && Schema::hasColumn('service_offerings', 'pdf_path')
        ? ServiceOffering::query()
            ->where('is_published', true)
            ->whereNotNull('pdf_path')
            ->orderBy('type')
            ->orderBy('sort_order')
            ->latest()
            ->get()
        : collect(),
]))->name('legalities');
Route::get('/portofolio', fn () => view('pages.portfolio', [
    'projects' => PortfolioProject::query()
        ->where('is_published', true)
        ->orderByDesc('is_featured')
        ->orderBy('sort_order')
        ->latest()
        ->get(),
]))->name('portfolio');
Route::get('/inventaris', [PublicInventoryController::class, 'index'])->name('inventory.index');
Route::get('/inventaris/{inventoryItem:slug}', [PublicInventoryController::class, 'show'])->name('inventory.show');
Route::redirect('/berita', '/inventaris')->name('news.index');
Route::get('/berita/{inventoryItem:slug}', fn (\App\Models\InventoryItem $inventoryItem) => redirect()->route('inventory.show', $inventoryItem))->name('news.show');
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
    Route::resource('/inventaris', AdminInventoryItemController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except(['show']);
    Route::redirect('/berita', '/admin/inventaris');
    Route::redirect('/berita/create', '/admin/inventaris/create');
    Route::get('/berita/{inventoryItem:slug}/edit', fn (\App\Models\InventoryItem $inventoryItem) => redirect('/admin/inventaris/' . $inventoryItem->slug . '/edit'));
    Route::resource('/kategori-inventaris', AdminInventoryCategoryController::class)
        ->parameters(['kategori-inventaris' => 'category'])
        ->only(['index', 'store', 'update', 'destroy']);
    Route::redirect('/kategori-berita', '/admin/kategori-inventaris');
    // Route::get('/pengaturan', [AdminController::class, 'settings']);
    Route::get('/profil', [AdminController::class, 'profile']);
    Route::post('/profil', [AdminController::class, 'updateProfile']);
    Route::match(['post', 'put'], '/profil/password', [AdminController::class, 'updatePassword']);
    Route::get('/admins', [AdminController::class, 'admins'])->name('admin.admins.index');
    Route::get('/admins/create', [AdminController::class, 'createAdmin'])->name('admin.admins.create');
    Route::post('/admins', [AdminController::class, 'storeAdmin'])->name('admin.admins.store');
    Route::get('/admins/{admin}/edit', [AdminController::class, 'editAdmin'])->name('admin.admins.edit');
    Route::put('/admins/{admin}', [AdminController::class, 'updateAdmin'])->name('admin.admins.update');
    Route::patch('/admins/{admin}/activate', [AdminController::class, 'activateAdmin'])->name('admin.admins.activate');
    Route::patch('/admins/{admin}/deactivate', [AdminController::class, 'deactivateAdmin'])->name('admin.admins.deactivate');
    Route::delete('/admins/{admin}', [AdminController::class, 'destroyAdmin'])->name('admin.admins.destroy');
    Route::get('/notifikasi-pesan', [AdminController::class, 'messageNotifications']);
    Route::get('/pesan-masuk', [AdminController::class, 'inbox']);
    Route::post('/logout', [AdminController::class, 'logout']);
    Route::resource('/karyawan', AdminEmployeeController::class)
        ->parameters(['karyawan' => 'employee'])
        ->except(['show']);
    Route::patch('karyawan/{employee}/activate', [AdminEmployeeController::class, 'activate'])->name('karyawan.activate');
    Route::patch('karyawan/{employee}/deactivate', [AdminEmployeeController::class, 'deactivate'])->name('karyawan.deactivate');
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
