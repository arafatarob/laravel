<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModeratorController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\StudioController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/services', [PublicPageController::class, 'services'])->name('services.index');
Route::get('/services/{service:slug}', [PublicPageController::class, 'service'])->name('services.show');
Route::get('/pricing', [PublicPageController::class, 'pricing'])->name('pricing');
Route::get('/gallery', [PublicPageController::class, 'gallery'])->name('gallery');
Route::get('/about', [PublicPageController::class, 'about'])->name('about');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PublicPageController::class, 'privacy'])->name('privacy');
Route::get('/book-now', [PublicPageController::class, 'booking'])->middleware('throttle:20,1')->name('booking.create');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

        Route::middleware('admin')->group(function (): void {
            Route::get('/', DashboardController::class)->name('dashboard');
            Route::resource('services', AdminServiceController::class)->except(['destroy', 'show']);
            Route::patch('/services/{service}/toggle', [AdminServiceController::class, 'toggle'])->name('services.toggle');
            Route::get('/moderators', [ModeratorController::class, 'index'])->name('moderators.index');
            Route::post('/moderators', [ModeratorController::class, 'store'])->name('moderators.store');
            Route::patch('/moderators/{moderator}', [ModeratorController::class, 'update'])->name('moderators.update');
            Route::get('/hours', [StudioController::class, 'hours'])->name('hours.index');
            Route::put('/hours', [StudioController::class, 'updateHours'])->name('hours.update');
            Route::get('/holidays', [StudioController::class, 'holidays'])->name('holidays.index');
            Route::post('/holidays', [StudioController::class, 'addHoliday'])->name('holidays.store');
            Route::delete('/holidays/{holiday}', [StudioController::class, 'deleteHoliday'])->name('holidays.destroy');
            Route::get('/settings', [StudioController::class, 'settings'])->name('settings.index');
            Route::put('/settings', [StudioController::class, 'updateSettings'])->name('settings.update');
            Route::get('/gallery', [StudioController::class, 'gallery'])->name('gallery.index');
            Route::post('/gallery', [StudioController::class, 'addGalleryImage'])->name('gallery.store');
            Route::delete('/gallery/{image}', [StudioController::class, 'deleteGalleryImage'])->name('gallery.destroy');
            Route::get('/templates', [StudioController::class, 'templates'])->name('templates.index');
            Route::put('/templates/{template}', [StudioController::class, 'updateTemplate'])->name('templates.update');
            Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
            Route::post('/notifications/{notification}/retry', [NotificationController::class, 'retry'])->name('notifications.retry');
            Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
            Route::get('/audit/export', [AuditLogController::class, 'export'])->name('audit.export');
        });

        Route::middleware('permission:bookings')->group(function (): void {
            Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/export', [AdminBookingController::class, 'export'])->name('bookings.export');
            Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
            Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
            Route::patch('/bookings/{booking}/reschedule', [AdminBookingController::class, 'reschedule'])->name('bookings.reschedule');
        });

        Route::middleware('permission:clients')->group(function (): void {
            Route::get('/clients', [AdminClientController::class, 'index'])->name('clients.index');
            Route::get('/clients/export', [AdminClientController::class, 'export'])->name('clients.export');
            Route::get('/clients/{client}', [AdminClientController::class, 'show'])->name('clients.show');
            Route::put('/clients/{client}', [AdminClientController::class, 'update'])->name('clients.update');
        });

        Route::middleware('permission:sessions')->group(function (): void {
            Route::get('/sessions/create', [AdminSessionController::class, 'create'])->name('sessions.create');
            Route::post('/sessions', [AdminSessionController::class, 'store'])->name('sessions.store');
        });
    });
});
