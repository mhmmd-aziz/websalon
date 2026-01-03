<x-admin-layout>
    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Laporan Keuangan</h1>
            <p class="text-gray-600">Rekapitulasi pendapatan bersih.</p>
        </div>
        
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-center bg-white p-2 rounded-lg shadow-sm border border-gray-200">
    <label class="text-xs text-gray-500 mr-2">Periode:</label>
    <input type="date" name="start_date" value="{{ $startDate }}" class="text-sm border-none focus:ring-0 text-gray-600 font-bold">
    <span class="px-2 text-gray-400">s/d</span>
    <input type="date" name="end_date" value="{{ $endDate }}" class="text-sm border-none focus:ring-0 text-gray-600 font-bold">
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded text-sm font-bold ml-2 hover:bg-gray-900 transition">
        Tampilkan Laporan
    </button>
</form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-green-50 p-6 rounded-xl border border-green-100">
            <p class="text-green-600 text-sm font-bold uppercase">Total Omset</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalRevenue) }}</h2>
        </div>
        <div class="bg-red-50 p-6 rounded-xl border border-red-100">
            <p class="text-red-600 text-sm font-bold uppercase">Komisi Stylist</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-1">- Rp {{ number_format($totalCommission) }}</h2>
        </div>
        <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
            <p class="text-blue-600 text-sm font-bold uppercase">Bersih (Net)</p>
            <h2 class="text-3xl font-bold text-blue-900 mt-1">Rp {{ number_format($netIncome) }}</h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <h3 class="font-bold text-gray-700">Rincian Transaksi Selesai</h3>
        </div>
        
        @if($transactions->isEmpty())
            <div class="p-10 text-center text-gray-500">Belum ada transaksi selesai pada periode ini.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Layanan</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pembayaran</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($transactions as $trx)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $trx->booking_date->format('d/m/Y') }} <br>
                                <span class="text-xs">{{ $trx->booking_date->format('H:i') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-mono text-xs font-bold bg-gray-100 px-2 py-1 rounded">{{ $trx->booking_code }}</span>
                                <div class="text-sm font-bold text-gray-800 mt-1">{{ $trx->user->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-800">{{ $trx->service->name }}</div>
                                <div class="text-xs text-gray-500">Stylist: {{ $trx->employee->name ?? '-' }}</div>
                            </td>
                            
                            {{-- LOGIKA DETEKSI PEMBAYARAN --}}
                            <td class="px-6 py-4 text-sm">
                                @if($trx->paymentMethod)
                                    {{-- Jika ada data Payment Method --}}
                                    <span class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                        <span class="font-bold text-gray-700">{{ $trx->paymentMethod->bank_name }}</span>
                                    </span>
                                @elseif(str_contains($trx->booking_code, 'WALKIN'))
                                    {{-- Jika Walk-in tapi ga pilih bank (Asumsi Cash) --}}
                                    <span class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                        <span class="font-bold text-gray-700">Cash / Tunai</span>
                                    </span>
                                @else
                                    {{-- Data Lama --}}
                                    <span class="text-xs text-gray-400">Transfer Manual</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="text-sm font-bold text-gray-900">Rp {{ number_format($trx->total_price) }}</div>
                                <div class="text-xs text-red-400">Komisi: -{{ number_format($trx->employee_commission) }}</div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin-layout>