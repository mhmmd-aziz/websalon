<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\AdminBookingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Service;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN DEPAN (LANDING PAGE)
Route::get('/', function () {
    $services = Service::all();

    // Logika Ketersediaan Kursi (Sederhana)
    $totalChairs = 10;
    $busyChairs = Booking::whereIn('status', ['processing', 'confirmed'])
        ->whereDate('booking_date', now())
        ->whereTime('booking_date', '<=', now())
        ->whereTime('booking_date', '>=', now()->subHours(1))
        ->count();

    $filled = Booking::where('status', 'processing')->count(); 
    $available = max(0, $totalChairs - $filled);

    return view('welcome', compact('services', 'available', 'totalChairs'));
})->name('home');

// 2. DASHBOARD REDIRECTOR (Mengarahkan sesuai Role)
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif (Auth::user()->role === 'employee') {
        return redirect()->route('employee.dashboard');
    } else {
        return redirect()->route('user.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');


// --- GROUP ADMIN ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard & Laporan
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
    
    // Manajemen Booking
    Route::get('/booking/create', [AdminBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/store', [AdminBookingController::class, 'store'])->name('booking.store');
    
    // Aksi Booking (Assign & Selesai)
    Route::put('/booking/{booking}/assign', [AdminController::class, 'assignEmployee'])->name('booking.assign');
    Route::put('/booking/{booking}/complete', [AdminController::class, 'completeBooking'])->name('booking.complete');

    // Pengaturan Komisi
    Route::put('/settings/commission', [AdminController::class, 'updateCommission'])->name('updateCommission');

    // Resource Controllers (CRUD)
    Route::resource('services', \App\Http\Controllers\AdminServiceController::class)->except(['create', 'edit', 'show']);
    Route::resource('employees', \App\Http\Controllers\AdminEmployeeController::class)->only(['index', 'store', 'destroy', 'update']);
    Route::resource('payments', \App\Http\Controllers\AdminPaymentController::class)->only(['index', 'store', 'destroy']);
});


// --- GROUP EMPLOYEE (STYLIST) - SUDAH DIPERBAIKI ---
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    
    // 1. Dashboard
    Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');
    
    // 2. ACTION: Mulai Tugas (Fix Error: employee.job.start)
    Route::put('/booking/{booking}/start', [EmployeeController::class, 'startJob'])->name('job.start');

    // 3. ACTION: Selesaikan Tugas (Fix Error: employee.job.finish)
    Route::put('/booking/{booking}/finish', [EmployeeController::class, 'finishJob'])->name('job.finish');

    // 4. ACTION: Toggle Status Online/Offline
    Route::put('/toggle-availability', [EmployeeController::class, 'toggleAvailability'])->name('toggleAvailability');
    
});


// --- GROUP USER (PELANGGAN) ---
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserBookingController::class, 'index'])->name('dashboard');
    Route::get('/booking', [UserBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [UserBookingController::class, 'store'])->name('booking.store');
    Route::put('/booking/{booking}/upload', [UserBookingController::class, 'uploadProof'])->name('booking.upload');
});


// --- ROUTE UMUM (Profile, API, Invoice) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// API Check Jadwal (Untuk Form Booking)
Route::get('/api/check-availability', [AvailabilityController::class, 'check'])->name('api.check-availability');

// Cetak Invoice (Akses untuk Admin, Employee, dan Pemilik Akun)
Route::get('/booking/{booking}/invoice', function (\App\Models\Booking $booking) {
    if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'employee' && Auth::user()->id !== $booking->user_id) {
        abort(403);
    }
    return view('invoice', compact('booking'));
})->middleware('auth')->name('booking.invoice');

require __DIR__.'/auth.php';