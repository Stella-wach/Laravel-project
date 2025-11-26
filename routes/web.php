<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

// Guest Controllers
use App\Http\Controllers\Guest\DashboardController as GuestDashboardController;
use App\Http\Controllers\Guest\RoomController as GuestRoomController;
use App\Http\Controllers\Guest\BookingController as GuestBookingController;
use App\Http\Controllers\Guest\PaymentController as GuestPaymentController;
use App\Http\Controllers\Guest\ReviewController;

// M-Pesa Controller
use App\Http\Controllers\MpesaController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage - Browse rooms
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [HomeController::class, 'rooms'])->name('rooms.index');
Route::get('/rooms/{roomType}', [HomeController::class, 'showRoom'])->name('rooms.show');
Route::post('/check-availability', [HomeController::class, 'checkAvailability'])->name('check.availability');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// M-Pesa Callback (Public - for Safaricom)
Route::post('/mpesa/callback', [MpesaController::class, 'callback'])->name('mpesa.callback');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin', 'check.status'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Room Types Management
    Route::resource('room-types', RoomTypeController::class);
    
    // Rooms Management
    Route::resource('rooms', RoomController::class);
    Route::post('rooms/{room}/change-status', [RoomController::class, 'changeStatus'])->name('rooms.change-status');
    
    // Bookings Management
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('bookings/{booking}/check-in', [AdminBookingController::class, 'checkIn'])->name('bookings.check-in');
    Route::post('bookings/{booking}/check-out', [AdminBookingController::class, 'checkOut'])->name('bookings.check-out');
    Route::post('bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');
    
    // Payments Management
    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    
    // Reports
    Route::get('reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('reports/revenue', [AdminDashboardController::class, 'revenueReport'])->name('reports.revenue');
    Route::get('reports/bookings', [AdminDashboardController::class, 'bookingsReport'])->name('reports.bookings');
    Route::get('reports/occupancy', [AdminDashboardController::class, 'occupancyReport'])->name('reports.occupancy');
    
    // Settings
    Route::get('settings', [AdminDashboardController::class, 'settings'])->name('settings');
    Route::put('settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
});

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'guest.role', 'check.status'])->prefix('guest')->name('guest.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [GuestDashboardController::class, 'index'])->name('dashboard');
    
    // Browse Rooms
    Route::get('/rooms', [GuestRoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/{roomType}', [GuestRoomController::class, 'show'])->name('rooms.show');
    Route::post('/rooms/check-availability', [GuestRoomController::class, 'checkAvailability'])->name('rooms.check-availability');
    
    // Bookings
    Route::get('/bookings', [GuestBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [GuestBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [GuestBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [GuestBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [GuestBookingController::class, 'cancel'])->name('bookings.cancel');
    
    // Payments
    Route::get('/bookings/{booking}/payment', [GuestPaymentController::class, 'show'])->name('payment.show');
    Route::post('/bookings/{booking}/pay', [GuestPaymentController::class, 'initiate'])->name('payment.initiate');
    Route::get('/payments', [GuestPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}/receipt', [GuestPaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('/payments/{payment}/download', [GuestPaymentController::class, 'download'])->name('payments.download');
    
    // Reviews
    Route::get('/bookings/{booking}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('reviews.store');
    
    // Profile
    Route::get('/profile', [GuestDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [GuestDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [GuestDashboardController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| Redirect authenticated users to their respective dashboards
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isGuest()) {
        return redirect()->route('guest.dashboard');
    }
    
    return redirect()->route('home');
})->name('dashboard');