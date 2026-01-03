<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserBookingController extends Controller
{
    // 1. DASHBOARD USER
    public function index()
    {
        $services = Service::all();
        
        // Ambil booking saya, urutkan dari yang terbaru
        $myBookings = Booking::with(['service', 'paymentMethod'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        
        // Ambil metode pembayaran aktif untuk modal bayar
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('user.dashboard', compact('services', 'myBookings', 'paymentMethods'));
    }

    // 2. FORM BOOKING
    public function create()
    {
        $services = Service::all();
        // Ambil semua data bank agar user bisa memilih
        $paymentMethods = PaymentMethod::where('is_active', true)->get(); 

        return view('user.booking', compact('services', 'paymentMethods'));
    }

    // 3. PROSES SIMPAN BOOKING (FIXED)
    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after:now',
            'payment_method_id' => 'required|exists:payment_methods,id', // WAJIB PILIH BANK
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Boleh kosong dulu
        ]);

        $service = Service::find($request->service_id);
        $bookingCode = 'SLN-' . strtoupper(Str::random(5));
        
        // Cek apakah ada file bukti bayar yang diupload langsung
        $proofName = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $proofName = time() . '_' . $bookingCode . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('payment_proofs'), $proofName);
        }

        // SIMPAN KE DATABASE
        Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'payment_method_id' => $request->payment_method_id, // <--- PENTING: Simpan Bank Pilihan User
            'booking_date' => $request->booking_date,
            'status' => 'pending', 
            'total_price' => $service->price,
            'payment_proof' => $proofName, // Simpan nama file jika ada
            'employee_id' => null, 
            'expires_at' => now()->addMinutes(30), // Kadaluarsa dalam 30 menit
        ]);

        // --- FITUR WHATSAPP ---
        $waMessage = "Halo Admin, saya baru saja booking via website.%0a%0a";
        $waMessage .= "Kode: *$bookingCode*%0a";
        $waMessage .= "Layanan: " . $service->name . "%0a";
        $waMessage .= "Jadwal: " . date('d M Y H:i', strtotime($request->booking_date));
        
        // Pastikan format nomor WA benar (tanpa +, pakai 62)
        $adminPhone = "6289607774463"; 
        $waLink = "https://wa.me/$adminPhone?text=$waMessage";

        return redirect()->route('user.dashboard')->with([
            'success' => 'Booking berhasil dibuat! Silakan lakukan pembayaran.',
            'wa_link' => $waLink
        ]);
    }

    // 4. UPLOAD BUKTI BAYAR SUSULAN (JIKA BAYAR NANTI)
    public function uploadProof(Request $request, Booking $booking)
    {
        // Security Check: Pastikan yang upload adalah pemilik booking
        if ($booking->user_id !== Auth::id()) abort(403);

        // Security Check: Cek Expired
        if ($booking->status === 'pending' && $booking->expires_at && now()->greaterThan($booking->expires_at)) {
            return redirect()->back()->with('error', 'Maaf, waktu pembayaran telah habis. Pesanan otomatis dibatalkan.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Proses Upload File
        if ($request->hasFile('payment_proof')) {
            // Hapus file lama jika ada (opsional, biar hemat storage)
            if ($booking->payment_proof && file_exists(public_path('payment_proofs/' . $booking->payment_proof))) {
                unlink(public_path('payment_proofs/' . $booking->payment_proof));
            }

            $file = $request->file('payment_proof');
            $filename = time() . '_' . $booking->booking_code . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('payment_proofs'), $filename);

            // Update Data
            $booking->update([
                'payment_proof' => $filename,
                // Kita update juga payment_method_id jika user menggantinya di form upload (optional)
                // 'payment_method_id' => $request->payment_method_id 
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.');
    }
}