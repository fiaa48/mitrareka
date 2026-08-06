<?php

use App\Http\Controllers\AdminAttendanceController;
use App\Http\Controllers\AdminAttendanceQrController;
use App\Http\Controllers\AdminWorkLocationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEmployeeController;
use App\Http\Controllers\AdminInventoryCategoryController;
use App\Http\Controllers\AdminInventoryItemController;
use App\Http\Controllers\AdminPortfolioProjectController;
use App\Http\Controllers\AdminPortfolioPageController;
use App\Http\Controllers\AdminServiceOfferingController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PublicInventoryController;
use App\Http\Controllers\SurveyServiceController;
use App\Http\Controllers\AdminSurveyServiceController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\AdminNotificationController;
use App\Models\PortfolioProject;
use App\Models\ServiceOffering;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', fn () => view('pages.home', [
    'latestNews' => app(PublicInventoryController::class)->latestForHomepage(),
]))->name('home');
Route::get('/tentang', fn () => view('pages.about', ['companyProfile' => \App\Models\CompanyProfile::singleton()]))->name('about');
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
    'companyProfile' => \App\Models\CompanyProfile::singleton(),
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
Route::get('/portofolio', function () {
    $projects = PortfolioProject::query()
        ->where('is_published', true)
        ->orderByDesc('is_featured')
        ->orderBy('sort_order')
        ->latest()
        ->get();

    return view('pages.portfolio', [
        'projects' => $projects,
        'provinces' => PortfolioProject::provinceOptions($projects),
        'portfolioPage' => \App\Models\CompanyProfile::singleton(),
    ]);
})->name('portfolio');
Route::get('/portofolio/{portfolioProject}', fn (\App\Models\PortfolioProject $portfolioProject) => abort_unless($portfolioProject->is_published, 404) ?: view('pages.portfolio-show', compact('portfolioProject')))->name('portfolio.show');
Route::get('/inventaris', [PublicInventoryController::class, 'index'])->name('inventory.index');
Route::get('/inventaris/{inventoryItem:slug}', [PublicInventoryController::class, 'show'])->name('inventory.show');
Route::redirect('/berita', '/inventaris')->name('news.index');
Route::get('/berita/{inventoryItem:slug}', fn (\App\Models\InventoryItem $inventoryItem) => redirect()->route('inventory.show', $inventoryItem))->name('news.show');
Route::get('/kontak', fn () => view('pages.contact'))->name('contact');
Route::post('/pesan-masuk', [ContactMessageController::class, 'store'])->name('contact-messages.store');
Route::patch('/pesan-masuk/{contactMessage}', [ContactMessageController::class, 'update'])->name('contact-messages.update');

Route::get('/portal', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/portal', [AdminController::class, 'login'])->name('admin.login.store');

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/profil-perusahaan', [CompanyProfileController::class, 'edit'])->name('admin.company-profile.edit');
    Route::put('/profil-perusahaan', [CompanyProfileController::class, 'update'])->name('admin.company-profile.update');
    Route::get('/legalitas', [CompanyProfileController::class, 'editLegalities'])->name('admin.legalities.edit');
    Route::put('/legalitas', [CompanyProfileController::class, 'updateLegalities'])->name('admin.legalities.update');
    Route::resource('/layanan/jasa-survei', AdminSurveyServiceController::class)
        ->names('admin.survey-services')
        ->parameters(['jasa-survei' => 'surveyService'])
        ->except(['show']);
    Route::resource('/layanan', AdminServiceOfferingController::class)
        ->parameters(['layanan' => 'layanan'])
        ->except(['show']);
    Route::resource('/portfolio', AdminPortfolioProjectController::class)
        ->parameters(['portfolio' => 'portfolioProject'])
        ->except(['show']);
    Route::get('/portfolio/halaman/pengaturan', [AdminPortfolioPageController::class, 'edit'])->name('admin.portfolio-page.edit');
    Route::put('/portfolio/halaman/pengaturan', [AdminPortfolioPageController::class, 'update'])->name('admin.portfolio-page.update');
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
    Route::get('/notifikasi', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
    Route::patch('/notifikasi/{notification}/baca', [AdminNotificationController::class, 'read'])->name('admin.notifications.read');
    Route::patch('/notifikasi/baca-semua', [AdminNotificationController::class, 'readAll'])->name('admin.notifications.read-all');
    Route::get('/pesan-masuk', [AdminController::class, 'inbox']);
    Route::patch('/pesan-masuk/{contactMessage}/reply', [AdminController::class, 'markAsReplied'])->name('admin.contact-messages.reply');
    Route::post('/logout', [AdminController::class, 'logout']);
    Route::resource('/karyawan', AdminEmployeeController::class)
        ->parameters(['karyawan' => 'employee']);
    Route::patch('karyawan/{employee}/activate', [AdminEmployeeController::class, 'activate'])->name('karyawan.activate');
    Route::patch('karyawan/{employee}/deactivate', [AdminEmployeeController::class, 'deactivate'])->name('karyawan.deactivate');
    Route::get('/absensi', [AdminAttendanceController::class, 'index']);
    Route::get('/absensi/qr-code', [AdminAttendanceQrController::class, 'index'])->name('admin.attendance.qr.index');
    Route::post('/absensi/qr-code/generate', [AdminAttendanceQrController::class, 'generate'])->name('admin.attendance.qr.generate');
    Route::get('/absensi/qr-code/download/{format}', [AdminAttendanceQrController::class, 'download'])->whereIn('format', ['png', 'pdf'])->name('admin.attendance.qr.company-download');
    Route::get('/lokasi-kantor', [AdminWorkLocationController::class, 'index'])->name('admin.work-locations.index');
    Route::post('/lokasi-kantor', [AdminWorkLocationController::class, 'store'])->name('admin.work-locations.store');
    Route::put('/lokasi-kantor/{workLocation}', [AdminWorkLocationController::class, 'update'])->name('admin.work-locations.update');
    Route::delete('/lokasi-kantor/{workLocation}', [AdminWorkLocationController::class, 'destroy'])->name('admin.work-locations.destroy');
    Route::patch('/lokasi-kantor/{workLocation}/toggle', [AdminWorkLocationController::class, 'toggle'])->name('admin.work-locations.toggle');
    Route::get('/absensi/karyawan/{employee}', [AdminAttendanceController::class, 'employeeDetail'])->name('admin.attendance.employee-detail');
    Route::get('/absensi/detail/{attendance}', [AdminAttendanceController::class, 'recordDetail'])->name('admin.attendance.record-detail');
    Route::post('/absensi/token', [AdminAttendanceController::class, 'refreshToken']);
    Route::get('/absensi/qr/download/{format}', [AdminAttendanceController::class, 'downloadQr'])->whereIn('format', ['png', 'pdf'])->name('admin.attendance.qr.download');
    Route::get('/absensi/rekap/{format}', [AdminAttendanceController::class, 'export'])->whereIn('format', ['excel', 'pdf'])->name('admin.attendance.export');
});

Route::get('/login', [AttendanceController::class, 'showLogin'])->name('attendance.login');
Route::post('/login', [AttendanceController::class, 'login'])->name('attendance.login.store');

Route::middleware('employee.auth')->group(function () {
    Route::get('/absensi', [AttendanceController::class, 'show'])->name('attendance.dashboard');
    Route::get('/absensi/metode', [AttendanceController::class, 'method'])->name('attendance.method');
    Route::get('/absensi/kantor', [AttendanceController::class, 'office'])->name('attendance.office');
    Route::get('/absensi/lapangan', fn () => view('attendance.field', ['employee' => \App\Models\Employee::query()->findOrFail(session('employee_id'))]))->name('attendance.field');
    Route::post('/absensi/lapangan', [AttendanceController::class, 'fieldStore'])->name('attendance.field.store');
    Route::get('/absensi/riwayat', [AttendanceController::class, 'history'])->name('attendance.history');
    Route::get('/absensi/profil', [AttendanceController::class, 'profile'])->name('attendance.profile');
    Route::put('/absensi/profil', [AttendanceController::class, 'updateProfile'])->name('attendance.profile.update');
    Route::post('/absensi', [AttendanceController::class, 'store']);
    Route::post('/absensi/logout', [AttendanceController::class, 'logout']);
});
