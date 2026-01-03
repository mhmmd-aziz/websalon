<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AdminBookingController extends Controller
{
    // Form Input Walk-in
    public function create()
    {
        $services = Service::all();
        // Ambil karyawan yang sedang ONLINE saja
        $employees = User::where('role', 'employee')->where('is_available', true)->get();
        return view('admin.bookings.create', compact('services', 'employees'));
    }

    // Simpan Data Walk-in
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string', // Nama tamu (bisa user baru/lama)
            'service_id' => 'required|exists:services,id',
            'employee_id' => 'required|exists:users,id',
        ]);

        $service = Service::find($request->service_id);
        
        // Buat Kode Booking
        $bookingCode = 'WALKIN-' . Str::upper(Str::random(6));

        // Karena ini Walk-in, kita anggap User-nya adalah Guest atau Admin sendiri yang mewakili
        // Atau idealnya kita punya user dummy "Guest Customer". 
        // Untuk simpelnya, kita pakai ID Admin yang login, tapi simpan nama aslinya di catatan (bisa dikembangkan).
        // TAPI biar rapi, kita cari user dengan email 'guest@salon.com', kalau gak ada kita buat.
        
        $guestUser = User::firstOrCreate(
            ['email' => 'guest@salon.com'],
            [
                'name' => 'Walk-in Guest',
                'password' => bcrypt('password'),
                'phone' => '-',
                'role' => 'user'
            ]
        );

        Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => $guestUser->id, // Pakai akun Guest
            'service_id' => $request->service_id,
            'employee_id' => $request->employee_id,
            'booking_date' => now(), // Datang SEKARANG
            'status' => 'confirmed', // Langsung Confirmed (karena sudah di toko)
            'total_price' => $service->price,
            'payment_proof' => 'cash_payment.jpg', // Dummy proof
            'expires_at' => null // Tidak ada expired
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Pelanggan Walk-in berhasil didaftarkan! Kursi telah terisi.');
    }
}