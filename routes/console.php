<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\User;
use App\Models\Booking;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    User::where('role', 'employee')->update(['is_available' => false]);
})->dailyAt('21:00');

Schedule::call(function () {
    
    $ghostBookings = Booking::where('status', 'pending')
                            ->whereNull('payment_proof') // Hanya yang belum upload bukti
                            ->where('expires_at', '<', now()) // Waktu 30 menit habis
                            ->get();

    foreach ($ghostBookings as $booking) {
        // Ubah status jadi canceled agar kursi terbuka lagi
        $booking->update(['status' => 'canceled']);
    }
    
})->everyMinute();


