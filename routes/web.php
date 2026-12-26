<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RouterController as AdminRouterController;
use App\Http\Controllers\Admin\VendorController as AdminVendorController;
use App\Http\Controllers\Mitra\AssignmentController as MitraAssignmentController;
use App\Http\Controllers\Mitra\AuthController as MitraAuthController;
use App\Http\Controllers\Mitra\DashboardController as MitraDashboardController;
use App\Http\Controllers\Mitra\ProfileController as MitraProfileController;
use App\Http\Controllers\Public\CategoryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\OrderController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PartnerRegistrationController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TrackingController;
use App\Http\Controllers\Public\VendorDirectoryController;
use Illuminate\Support\Facades\Route;

// Beranda & SEO
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('seo.sitemap');

// Kategori Jasa
Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/kategori/{slug}', [CategoryController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('categories.show');

// Pendaftaran Mandiri Mitra & Halaman Informasi Statis
Route::get('/gabung-mitra', [PartnerRegistrationController::class, 'create'])->name('partner.register');
Route::post('/gabung-mitra', [PartnerRegistrationController::class, 'store'])
    ->middleware('throttle:public-form')
    ->name('partner.store');
Route::get('/cara-kerja', [PageController::class, 'howItWorks'])->name('pages.how-it-works');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('pages.about');
Route::get('/bantuan', [PageController::class, 'help'])->name('pages.help');
Route::get('/kontak', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/kontak', [PageController::class, 'storeContact'])
    ->middleware('throttle:public-form')
    ->name('pages.contact.store');

// Pemesanan, Pelacakan Tiket & Ulasan Terverifikasi
Route::get('/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [OrderController::class, 'store'])
    ->middleware('throttle:order-submit')
    ->name('orders.store');
Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/lacak', [TrackingController::class, 'lookup'])
    ->middleware('throttle:tracking')
    ->name('tracking.lookup');
Route::post('/lacak/{ticket_code}/review', [TrackingController::class, 'storeReview'])
    ->middleware('throttle:public-form')
    ->name('tracking.review.store');

// Panel Mitra (WAJIB didefinisikan sebelum rute dinamis /mitra/{slug})
Route::prefix('mitra')->name('mitra.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [MitraAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [MitraAuthController::class, 'login'])
            ->middleware('throttle:auth')
            ->name('login.attempt');
    });

    Route::middleware(['auth', 'role:mitra'])->group(function (): void {
        Route::post('/logout', [MitraAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [MitraDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [MitraProfileController::class, 'edit'])->name('profile');
        Route::patch('/profil', [MitraProfileController::class, 'update'])->name('profile.update');
        Route::get('/penugasan/{assignment}', [MitraAssignmentController::class, 'show'])->name('assignments.show');
        Route::post('/penugasan/{assignment}/terima', [MitraAssignmentController::class, 'accept'])->name('assignments.accept');
        Route::post('/penugasan/{assignment}/tolak', [MitraAssignmentController::class, 'reject'])->name('assignments.reject');
        Route::patch('/penugasan/{assignment}/status', [MitraAssignmentController::class, 'updateStatus'])->name('assignments.update-status');
        Route::get('/penugasan/{assignment}/bukti', [MitraAssignmentController::class, 'evidence'])->name('assignments.evidence');
    });
});

// Direktori Mitra Publik
Route::get('/mitra', [VendorDirectoryController::class, 'index'])->name('vendors.index');
Route::get('/mitra/{slug}', [VendorDirectoryController::class, 'show'])
    ->where('slug', '(?!login$|logout$|dashboard$|penugasan$|profil$)[a-z0-9-]+')
    ->name('vendors.show');

// Panel Admin
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:auth')
            ->name('login.attempt');
    });

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/router', [AdminRouterController::class, 'index'])->name('router.index');
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/assign', [AdminRouterController::class, 'assign'])->name('orders.assign');
        Route::post('/orders/{order}/reset-round', [AdminRouterController::class, 'resetRound'])->name('orders.reset-round');
        Route::patch('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/orders/{order}/bukti', [AdminOrderController::class, 'evidence'])->name('orders.evidence');
        Route::get('/vendors', [AdminVendorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/{vendor}', [AdminVendorController::class, 'show'])->name('vendors.show');
        Route::patch('/vendors/{vendor}/verify', [AdminVendorController::class, 'verify'])->name('vendors.verify');
        Route::get('/logs', [AdminAuditLogController::class, 'index'])->name('logs.index');
    });
});
