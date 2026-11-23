<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\TrackingEventController;
use App\Http\Controllers\UserController;
use App\Models\Notification;
use Illuminate\Support\Facades\Route;

// Landing Page (Halaman Utama)
Route::get('/', function () {
    return view('landing');
})->name('home');

// Public Tracking (Halaman Khusus Pelacakan Resi)
Route::get('/track', [PublicTrackingController::class, 'index'])->name('tracking.public');
Route::post('/currency/switch', [\App\Http\Controllers\CurrencyController::class, 'switchCurrency'])->name('currency.switch');

// Authentication Routes (Guests only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Account Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Shipments Resource & Digital Consignment Documents
    Route::resource('shipments', ShipmentController::class);
    Route::get('/shipments/{shipment}/waybill', [ShipmentController::class, 'waybill'])
        ->name('shipments.waybill');
    Route::post('/shipments/{shipment}/simulate-ping', [ShipmentController::class, 'simulatePing'])
        ->name('shipments.simulatePing');

    // Tracking Events (Append-only)
    Route::post('/shipments/{shipment}/tracking', [TrackingEventController::class, 'store'])
        ->name('shipments.tracking.store');

    // Shipment Exceptions
    Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])
        ->name('shipments.exceptions.store');
    Route::patch('/exceptions/{exception}', [ShipmentExceptionController::class, 'update'])
        ->name('exceptions.update');

    // Notifications (Role-Based Notification Center)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Locations & Carriers (Viewable by Staff & Admin, modifications by Admin)
    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
    Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');

    // Admin-Only Routes
    Route::middleware('role:admin')->group(function () {
        // Location Management
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');

        // Carrier Management
        Route::post('/carriers', [CarrierController::class, 'store'])->name('carriers.store');
        Route::put('/carriers/{carrier}', [CarrierController::class, 'update'])->name('carriers.update');
        Route::delete('/carriers/{carrier}', [CarrierController::class, 'destroy'])->name('carriers.destroy');

        // User & Role Management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // System Audit Trail
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
