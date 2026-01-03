<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Menampilkan Dashboard Karyawan
     */
    public function index()
    {
        // Ambil data diri karyawan yang sedang login
        $employee = Auth::user();

        // 1. Cek apakah ada pekerjaan yang SEDANG dikerjakan (Processing)
        // Kita gunakan 'first()' karena karyawan hanya boleh mengerjakan 1 tugas dalam satu waktu
        $activeJob = Booking::with(['user', 'service'])
            ->where('employee_id', $employee->id)
            ->where('status', 'processing')
            ->first();

        // 2. Daftar Antrian (Confirmed) - Tugas baru yang masuk dan perlu dikerjakan
        $queue = Booking::with(['user', 'service'])
            ->where('employee_id', $employee->id)
            ->where('status', 'confirmed') // Status confirmed berarti sudah di-assign admin
            ->orderBy('booking_date', 'asc')
            ->get();

        // 3. Riwayat Selesai HARI INI
        $completedToday = Booking::with(['user', 'service'])
            ->where('employee_id', $employee->id)
            ->where('status', 'completed')
            ->whereDate('updated_at', now()) // Cek tanggal update terakhir (saat diselesaikan)
            ->orderBy('updated_at', 'desc')
            ->get();

        // 4. Hitung Komisi Bulan Ini
        $monthlyCommission = Booking::where('employee_id', $employee->id)
            ->where('status', 'completed')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('employee_commission');

        // Kirim semua variabel ke View
        return view('employee.dashboard', compact(
            'employee', 
            'activeJob', 
            'queue', 
            'completedToday', 
            'monthlyCommission'
        ));
    }

    /**
     * Ubah Status Ketersediaan (Online/Offline)
     */
    public function toggleAvailability()
    {
        /** @var User $user */
        $user = Auth::user();
        
        // Toggle status (Jika 1 jadi 0, Jika 0 jadi 1)
        $user->is_available = !$user->is_available;
        $user->save();

        $statusText = $user->is_available ? 'Siap Menerima Order ✅' : 'Status: Istirahat ⛔';
        return redirect()->back()->with('success', $statusText);
    }

    /**
     * Mulai Pekerjaan (Ubah status dari Confirmed -> Processing)
     */
    public function startJob(Booking $booking)
    {
        // 1. Keamanan: Pastikan tugas ini milik karyawan yang login
        if ($booking->employee_id !== Auth::id()) {
            abort(403, 'Akses Ditolak. Ini bukan tugas Anda.');
        }

        // 2. Cek apakah sedang mengerjakan job lain?
        // Karyawan tidak boleh start job baru jika yang lama belum selesai
        $isBusy = Booking::where('employee_id', Auth::id())
            ->where('status', 'processing')
            ->exists();

        if ($isBusy) {
            return redirect()->back()->with('error', 'Selesaikan pekerjaan saat ini dulu sebelum mulai yang baru!');
        }

        // 3. Update Status
        $booking->update(['status' => 'processing']);

        return redirect()->back()->with('success', 'Selamat bekerja! Timer dimulai.');
    }

    /**
     * Selesai Pekerjaan (Ubah status dari Processing -> Completed & Hitung Gaji)
     */
    public function finishJob(Booking $booking)
    {
        // 1. Keamanan: Pastikan tugas ini milik karyawan yang login
        if ($booking->employee_id !== Auth::id()) {
            abort(403, 'Akses Ditolak. Ini bukan tugas Anda.');
        }

        // 2. Ambil Setting Persentase Komisi dari Database
        // Jika tidak ada setting, default ke 0% (atau bisa diubah misal 10)
        $percentSetting = Setting::where('key', 'employee_commission_percent')->first();
        $percent = $percentSetting ? (float)$percentSetting->value : 0;

        // 3. Hitung Nominal Komisi
        $commissionAmount = ($booking->total_price * $percent) / 100;

        // 4. Update Data Booking
        $booking->update([
            'status' => 'completed',
            'employee_commission' => $commissionAmount
        ]);

        return redirect()->back()->with('success', 'Pekerjaan selesai! Komisi Rp ' . number_format($commissionAmount) . ' berhasil dicatat.');
    }
}