<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use App\Models\Setting; // Pastikan model Setting ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->format('Y-m-d');

        // 1. STATISTIK KARTU (Tetap Hari Ini)
        $totalIncomeToday = Booking::whereDate('booking_date', $today)->where('status', 'completed')->sum('total_price');
        $bookingsToday = Booking::whereDate('booking_date', $today)->count();
        
        $onlineEmployees = User::where('role', 'employee')->where('is_available', true)->count();
        $totalEmployees = User::where('role', 'employee')->count();
        $employeeStatusText = "$onlineEmployees / $totalEmployees Orang Online";

        // Ambil Setting Persen Komisi (Default 0 jika belum ada)
        $currentPercent = Setting::where('key', 'employee_commission_percent')->value('value') ?? 0;

        // 2. PESANAN AKTIF (Tabel Bawah - Pending, Confirmed, Processing)
        $recentBookings = Booking::with(['user', 'service', 'employee', 'paymentMethod'])
            ->whereIn('status', ['pending', 'confirmed', 'processing'])
            ->whereDate('booking_date', '>=', $today)
            ->orderBy('booking_date', 'asc')
            ->get();

        // --- LOGIKA FILTER GRAFIK ---
        // Default: 7 Hari terakhir jika tidak ada input filter
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : now()->subDays(6);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : now();

        // 3. DATA GRAFIK PENDAPATAN (Dinamis)
        $incomeData = [];
        $incomeLabels = [];
        
        $period = CarbonPeriod::create($startDate, $endDate);
        foreach ($period as $date) {
            $incomeLabels[] = $date->format('d M');
            $incomeData[] = Booking::whereDate('booking_date', $date->format('Y-m-d'))
                ->where('status', 'completed')
                ->sum('total_price');
        }

        // 4. DATA GRAFIK LAYANAN (Dinamis)
        $topServices = Booking::select('service_id', DB::raw('count(*) as total'))
            ->where('status', 'completed')
            ->whereBetween('booking_date', [$startDate->format('Y-m-d').' 00:00:00', $endDate->format('Y-m-d').' 23:59:59'])
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('service')
            ->get();
            
        $serviceLabels = $topServices->pluck('service.name');
        $serviceData = $topServices->pluck('total');

        // Format tanggal untuk value input form di view
        $startStr = $startDate->format('Y-m-d');
        $endStr = $endDate->format('Y-m-d');

        return view('admin.dashboard', compact(
            'totalIncomeToday', 'bookingsToday', 'employeeStatusText', 'recentBookings', 'currentPercent',
            'incomeLabels', 'incomeData', 'serviceLabels', 'serviceData',
            'startStr', 'endStr'
        ));
    }

    // Method Assign Stylist (Tombol Proses)
    public function assignEmployee(Request $request, Booking $booking)
    {
        $request->validate(['employee_id' => 'required|exists:users,id']);
        
        $booking->update([
            'employee_id' => $request->employee_id,
            'status' => 'confirmed'
        ]);

        return redirect()->back()->with('success', 'Stylist berhasil ditugaskan!');
    }

    // Method Update Komisi (Tombol Simpan Persen)
    public function updateCommission(Request $request)
    {
        $request->validate(['commission_percent' => 'required|numeric|min:0|max:100']);
        
        Setting::updateOrCreate(
            ['key' => 'employee_commission_percent'],
            ['value' => $request->commission_percent]
        );

        return redirect()->back()->with('success', 'Persentase komisi berhasil diperbarui!');
    }

    // Method Laporan Keuangan
    public function reports(Request $request)
{
    // Default: Ambil data bulan ini
    $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
    $endDate = $request->input('end_date', now()->endOfMonth()->format('Y-m-d'));

    // AMBIL TRANSAKSI YANG SUDAH SELESAI (Completed)
    $transactions = \App\Models\Booking::with(['user', 'service', 'employee', 'paymentMethod'])
        ->where('status', 'completed')
        ->whereDate('updated_at', '>=', $startDate)
        ->whereDate('updated_at', '<=', $endDate)
        ->orderBy('updated_at', 'desc')
        ->get();

    // Hitung Total
    $totalRevenue = $transactions->sum('total_price');
    $totalCommission = $transactions->sum('employee_commission');
    $netIncome = $totalRevenue - $totalCommission;

    // PERBAIKAN DISINI: Tambahkan '.index' agar sesuai dengan folder Anda
    return view('admin.reports.index', compact('transactions', 'totalRevenue', 'totalCommission', 'netIncome', 'startDate', 'endDate'));
}

    public function completeBooking(Booking $booking)
    {
        $booking->update([
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Pesanan selesai! Pendapatan telah dicatat.');
    }
}