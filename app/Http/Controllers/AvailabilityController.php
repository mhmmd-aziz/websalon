<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User; // <--- Jangan lupa import User
use Illuminate\Http\Request;
use Carbon\Carbon;

class AvailabilityController extends Controller
{
    public function check(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'service_id' => 'required|exists:services,id'
        ]);

        $date = $request->date;
        $serviceId = $request->service_id;
        $serviceDuration = Service::find($serviceId)->duration_minutes;

        // --- LOGIKA BARU: Kursi Dinamis ---
        // Hitung berapa karyawan yang statusnya 'is_available' (Online)
        $onlineEmployees = User::where('role', 'employee')
                               ->where('is_available', true)
                               ->count();

        // Jika tidak ada karyawan online, berarti kursi 0 (Toko Tutup/Penuh)
        $totalChairs = $onlineEmployees; 

        // Jam Operasional
        $startHour = 9;
        $endHour = 20;

        $slots = [];

        // Ambil booking aktif di tanggal tersebut
        $bookings = Booking::whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'processing'])
            ->get();

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $timeString = sprintf('%02d:00', $hour); 
            $currentSlotStart = Carbon::parse("$date $timeString");
            $currentSlotEnd = $currentSlotStart->copy()->addMinutes($serviceDuration);

            $bookedCount = 0;

            foreach ($bookings as $booking) {
                $existingStart = Carbon::parse($booking->booking_date);
                $existingEnd = $existingStart->copy()->addMinutes($booking->service->duration_minutes);

                // Cek Tabrakan Waktu
                if ($currentSlotStart < $existingEnd && $currentSlotEnd > $existingStart) {
                    $bookedCount++;
                }
            }

            // --- LOGIKA PENUH ---
            // Jika Total Kursi 0 (gak ada karyawan), otomatis dianggap penuh
            if ($totalChairs == 0) {
                $isFull = true;
            } else {
                $isFull = $bookedCount >= $totalChairs;
            }
            
            $isPast = $currentSlotStart->isPast();

            $slots[] = [
                'time' => $timeString,
                'available' => !$isFull && !$isPast,
                'booked_count' => $bookedCount,
                'total_chairs' => $totalChairs, // Debugging: biar tau kursi ada berapa
                'status' => $isPast ? 'expired' : ($isFull ? 'full' : 'open')
            ];
        }

        return response()->json($slots);
    }
}