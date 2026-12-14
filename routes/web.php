<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;

use App\Http\Middleware\AdminAuth;
use App\Http\Controllers\Guest\LandingPageController;
use App\Http\Controllers\Guest\GuestSettingsController;
use App\Http\Controllers\Guest\GuestAccountController;
use App\Http\Controllers\Guest\GuestPropertyController;
use App\Http\Controllers\Guest\ReservationController;
use App\Http\Controllers\Auth\GuestLoginController;
use App\Http\Controllers\Auth\GuestRegisterController;
use App\Http\Controllers\Auth\GoogleController;

use App\Http\Controllers\Host\HostDashboardController;
use App\Http\Controllers\Host\HostPropertyController;
use App\Http\Controllers\Host\HostReservationController;


Route::get('/', [LandingPageController::class, 'index'])->name('guest.landing');
Route::get('search-properties', [LandingPageController::class, 'search'])->name('guest.properties.search');
Route::get('login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [GoogleController::class, 'handleGoogleCallback']);


Route::prefix('guest')->group(function () {

    Route::get('login', [GuestLoginController::class, 'index'])->name('guest.login');
    Route::post('login', [GuestLoginController::class, 'login'])->name('guest.login.submit');
    Route::get('register', [GuestRegisterController::class, 'index'])->name('guest.register');
    Route::post('register', [GuestRegisterController::class, 'store'])->name('guest.register.submit');
    Route::post('logout', [GuestLoginController::class, 'logout'])->name('guest.logout');

    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('settings', [GuestSettingsController::class, 'index'])->name('guest.settings');
    Route::get('/upgrade-to-host', [GuestAccountController::class, 'showUpgradeForm'])->name('guest.upgrade.form');
    Route::post('/upgrade-to-host', [GuestAccountController::class, 'submitUpgradeRequest'])->name('guest.upgrade.submit');

    Route::get('properties', [GuestPropertyController::class, 'index'])->name('guest.properties.index');
    Route::get('properties/{property}', [LandingPageController::class, 'show'])->name('guest.property.show');

    Route::post('/reserve/{id}', [ReservationController::class, 'store'])->name('reserve.store');
    Route::get('/my-reservations', [ReservationController::class, 'myReservations'])->name('guest.reservations');
    Route::post('/reservations/{reservation}/pay', [ReservationController::class, 'processPayment'])->name('reservations.pay');
    Route::post('/reservations/{id}/review', [App\Http\Controllers\Guest\ReservationController::class, 'storeReview'])->name('guest.reservations.review');
});


Route::prefix('host')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [HostDashboardController::class, 'index'])->name('host.dashboard');
    Route::get('bookings', [HostDashboardController::class, 'bookings'])->name('host.bookings');

    Route::get('properties', [HostPropertyController::class, 'index'])->name('host.properties');
    Route::get('properties/create', [HostPropertyController::class, 'create'])->name('host.properties.create');
    Route::post('properties', [HostPropertyController::class, 'store'])->name('host.properties.store');
    Route::get('properties/{id}', [HostPropertyController::class, 'show'])->name('host.properties.show');
    Route::post('properties/{property}', [HostPropertyController::class, 'update'])->name('host.properties.update');
    Route::delete('/host/properties/{id}', [HostPropertyController::class, 'destroy'])->name('host.properties.destroy');

    Route::get('reservations', [HostReservationController::class, 'index'])->name('host.reservations');
    Route::patch('reservations/{id}/status', [HostReservationController::class, 'updateStatus'])->name('host.reservations.update');

    Route::get('billing', [App\Http\Controllers\Host\HostBillingController::class, 'index'])->name('host.billing.index');
    Route::post('/billing/reservations/{id}/cancel', [App\Http\Controllers\Host\HostBillingController::class, 'cancelReservation'])->name('host.billing.cancel');
    Route::post('/billing/reservations/{id}/complete-cash', [App\Http\Controllers\Host\HostBillingController::class, 'completeCashPayment'])->name('host.billing.complete-cash');
    
    Route::get('/payout-setup', [App\Http\Controllers\Host\PayoutSetupController::class, 'index'])->name('payout.setup');
    Route::post('/payout-setup', [App\Http\Controllers\Host\PayoutSetupController::class, 'update'])->name('payout.update');


    Route::get('/calendar', [App\Http\Controllers\Host\HostCalendarController::class, 'index'])->name('host.calendar');

    Route::get('/reviews', [App\Http\Controllers\Host\HostReviewController::class, 'index'])->name('host.reviews');
});


Route::prefix('admin')->group(function () {
    Route::get('login', [AdminLoginController::class, 'index'])->name('admin.login');
    Route::post('login', [AdminLoginController::class, 'login'])->name('admin.login.submit');

    Route::middleware([AdminAuth::class])->group(function () {
        Route::get('Overview', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('Hosts', [DashboardController::class, 'hostAnalytics'])->name('admin.host');
        
        Route::get('users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/export/csv', [UserController::class, 'exportCsv'])->name('admin.users.export.csv');
        Route::get('/users/export/pdf', [UserController::class, 'exportPdf'])->name('admin.users.export.pdf');

        Route::get('hosts', [HostController::class, 'index'])->name('admin.hosts.index');
        Route::post('hosts/{id}/approve', [HostController::class, 'approve'])->name('admin.hosts.approve');
        Route::post('hosts/{id}/reject', [HostController::class, 'reject'])->name('admin.hosts.reject');
        Route::get('hosts/{id}', [HostController::class, 'show'])->name('admin.hosts.show');
        Route::get('/hosts/export/csv', [HostController::class, 'exportCsv'])->name('admin.hosts.export.csv');
        Route::get('/hosts/export/pdf', [HostController::class, 'exportPdf'])->name('admin.hosts.export.pdf');

        Route::get('properties', [PropertyController::class, 'index'])->name('admin.properties.index');
        Route::patch('properties/{id}/toggle-status', [PropertyController::class, 'toggleStatus'])->name('admin.properties.toggleStatus');

        Route::get('profile', [ProfileController::class, 'index'])->name('admin.profile.index');
        Route::post('profile/update', [ProfileController::class, 'update'])->name('admin.profile.update');
        Route::post('profile/update-image', [ProfileController::class, 'updateImage'])->name('admin.profile.updateImage');
        Route::post('profile/update-password', [ProfileController::class, 'updatePassword'])->name('admin.profile.updatePassword');
        
        Route::get('settings', [SettingsController::class, 'index'])->name('admin.settings.index');
        Route::post('settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        Route::post('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    });
});