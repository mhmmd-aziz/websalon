<x-admin-layout>
    {{-- Import Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Overview</h1>
            <p class="text-gray-600">Pantau performa bisnis salon Anda hari ini.</p>
        </div>
        <a href="{{ route('admin.booking.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg flex items-center transform transition hover:scale-105">
            + Input Pelanggan Walk-in
        </a>
    </div>

    {{-- 1. KARTU STATISTIK RINGKAS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Income --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 rounded-full bg-pink-100 text-pink-600 mr-4">💰</div>
            <div>
                <div class="text-gray-500 text-sm">Pendapatan Hari Ini</div>
                <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalIncomeToday) }}</div>
            </div>
        </div>
        {{-- Booking --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">📅</div>
            <div>
                <div class="text-gray-500 text-sm">Booking Masuk</div>
                <div class="text-2xl font-bold text-gray-800">{{ $bookingsToday }} Pesanan</div>
            </div>
        </div>
        {{-- Stylist --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">💇‍♀️</div>
            <div>
                <div class="text-gray-500 text-sm">Status Stylist</div>
                <div class="text-2xl font-bold text-gray-800">{{ $employeeStatusText }}</div>
            </div>
        </div>
    </div>

    {{-- 2. PENGATURAN KOMISI KARYAWAN --}}
    <div class="bg-white overflow-hidden shadow-sm rounded-xl mb-8 border border-gray-100">
        <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">⚙️ Pengaturan Komisi Karyawan</h3>
                    <p class="text-sm text-gray-500">Persentase gaji per layanan.</p>
                </div>
            </div>
            <form action="{{ route('admin.updateCommission') }}" method="POST" class="flex items-center gap-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                @csrf @method('PUT')
                <div class="relative rounded-md shadow-sm">
                    <input type="number" name="commission_percent" value="{{ $currentPercent }}" 
                           class="form-input block w-24 rounded-md border-gray-300 pl-3 pr-8 focus:border-purple-500 focus:ring-purple-500 sm:text-sm text-right font-bold text-gray-800" placeholder="0">
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <span class="text-gray-500 sm:text-sm font-bold">%</span>
                    </div>
                </div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-bold shadow transition">Simpan</button>
            </form>
        </div>
    </div>

    {{-- FILTER GRAFIK --}}
    <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-4 gap-4">
        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            📊 Statistik & Analisa
        </h3>
        
        {{-- FORM FILTER TANGGAL --}}
        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center bg-white p-1.5 rounded-lg shadow-sm border border-gray-200">
            <label class="text-xs text-gray-500 ml-2 mr-2">Filter:</label>
            <input type="date" name="start_date" value="{{ $startStr }}" class="text-sm border-none focus:ring-0 text-gray-600 bg-transparent h-8">
            <span class="px-1 text-gray-400">-</span>
            <input type="date" name="end_date" value="{{ $endStr }}" class="text-sm border-none focus:ring-0 text-gray-600 bg-transparent h-8">
            <button type="submit" class="bg-salon-600 text-white px-3 py-1.5 rounded text-xs font-bold ml-2 hover:bg-salon-700 transition">
                Terapkan
            </button>
        </form>
    </div>

    {{-- 3. GRAFIK (DATA TERFILTER) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        {{-- Grafik Pendapatan --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tren Pendapatan</h3>
            <canvas id="incomeChart" height="150"></canvas>
        </div>

        {{-- Grafik Layanan --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Layanan Terlaris</h3>
            <canvas id="serviceChart" height="150"></canvas>
        </div>
    </div>

    {{-- 4. TABEL PESANAN AKTIF --}}
    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
        <div class="p-6 bg-white border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Pesanan Aktif (Perlu Ditangani)</h3>
            
            @if($recentBookings->isEmpty())
                <p class="text-gray-500 italic text-center py-4">Tidak ada antrian saat ini.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Info</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Layanan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bukti Bayar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status & Penugasan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentBookings as $booking)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-salon-600">{{ $booking->booking_code }}</div>
                                    <div class="text-xs text-gray-500">{{ $booking->booking_date->format('d M, H:i') }}</div>
                                    <div class="text-xs font-bold text-gray-700">{{ $booking->user->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-pink-100 text-pink-800">{{ $booking->service->name }}</span>
                                </td>
                                
                                {{-- BUKTI BAYAR --}}
                                <td class="px-6 py-4">
                                    @if($booking->payment_proof)
                                        <div x-data="{ showProof: false }">
                                            @if($booking->paymentMethod)
                                                <div class="text-[10px] font-bold text-blue-600 uppercase mb-1 bg-blue-50 inline-block px-1 rounded">
                                                    Via {{ $booking->paymentMethod->bank_name }}
                                                </div>
                                            @else
                                                <div class="text-[10px] font-bold text-gray-500 uppercase mb-1">Transfer Manual</div>
                                            @endif
                                            <div>
                                                <button @click="showProof = true" class="text-xs text-salon-600 underline font-bold hover:text-salon-800">📷 Lihat Foto</button>
                                            </div>
                                            <div x-show="showProof" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80 p-4">
                                                <div @click.away="showProof = false" class="bg-white p-2 rounded max-w-sm w-full relative shadow-2xl">
                                                    <button @click="showProof = false" class="absolute -top-3 -right-3 bg-red-500 text-white rounded-full w-8 h-8 font-bold shadow hover:bg-red-600">&times;</button>
                                                    <img src="{{ asset('payment_proofs/' . $booking->payment_proof) }}" class="w-full rounded border border-gray-200">
                                                    <div class="text-center mt-3 pb-2"><div class="text-sm font-bold text-green-600">Bukti Transfer Masuk</div></div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        @if(str_contains($booking->booking_code, 'WALKIN'))
                                            <span class="text-xs text-purple-600 font-bold bg-purple-50 px-2 py-1 rounded">Walk-In (Kasir)</span>
                                        @else
                                            <span class="text-xs text-red-500 bg-red-50 px-2 py-1 rounded">Belum Upload</span>
                                        @endif
                                    @endif
                                </td>

                                {{-- STATUS & ASSIGN (DITAMBAHKAN TOMBOL SELESAI) --}}
                                <td class="px-6 py-4">
                                    @if($booking->employee_id)
                                        {{-- SUDAH ASSIGN (HIJAU) --}}
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                            <div class="flex items-center gap-2 mb-1">
                                                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                                                <span class="text-xs font-bold text-green-700">Sedang Dikerjakan</span>
                                            </div>
                                            <div class="text-xs text-gray-600">Stylist: <span class="font-bold">{{ $booking->employee->name }}</span></div>
                                            
                                            {{-- TOMBOL SELESAIKAN PESANAN (BARU) --}}
                                            <form action="{{ route('admin.booking.complete', $booking->id) }}" method="POST" class="mt-2 pt-2 border-t border-green-200">
                                                @csrf @method('PUT')
                                                
                                            </form>

                                            {{-- Toggle Ubah Stylist --}}
                                            <div x-data="{ editMode: false }" class="mt-2 text-center">
                                                <button @click="editMode = !editMode" class="text-[10px] text-gray-400 underline hover:text-gray-600">Salah Stylist?</button>
                                                <div x-show="editMode" class="mt-2">
                                                    <form action="{{ route('admin.booking.assign', $booking->id) }}" method="POST" class="flex flex-col gap-2">
                                                        @csrf @method('PUT')
                                                        <select name="employee_id" class="text-[10px] rounded border-gray-300 w-full p-1" required>
                                                            @foreach(\App\Models\User::where('role', 'employee')->where('is_available', true)->get() as $emp)
                                                                <option value="{{ $emp->id }}" {{ $booking->employee_id == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit" class="bg-gray-600 text-white px-2 py-1 rounded text-[10px] font-bold">Simpan</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        {{-- BELUM ASSIGN (KUNING) --}}
                                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                            <div class="text-xs font-bold text-yellow-700 mb-2">⚠️ Perlu Penugasan</div>
                                            <form action="{{ route('admin.booking.assign', $booking->id) }}" method="POST" class="flex flex-col gap-2">
                                                @csrf @method('PUT')
                                                <select name="employee_id" class="text-xs rounded border-gray-300 w-full" required>
                                                    <option value="" disabled selected>Pilih Staff Online</option>
                                                    @foreach(\App\Models\User::where('role', 'employee')->where('is_available', true)->get() as $emp)
                                                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="bg-salon-600 text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-salon-700 shadow w-full">Assign & Konfirmasi</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- SCRIPT GRAPH --}}
    <script>
        const incomeLabels = @json($incomeLabels);
        const incomeData = @json($incomeData);
        const serviceLabels = @json($serviceLabels);
        const serviceData = @json($serviceData);

        const ctxIncome = document.getElementById('incomeChart').getContext('2d');
        new Chart(ctxIncome, {
            type: 'line',
            data: {
                labels: incomeLabels,
                datasets: [{ label: 'Pendapatan', data: incomeData, borderColor: '#db2777', backgroundColor: 'rgba(219, 39, 119, 0.1)', borderWidth: 2, fill: true, tension: 0.4 }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        const ctxService = document.getElementById('serviceChart').getContext('2d');
        new Chart(ctxService, {
            type: 'doughnut',
            data: {
                labels: serviceLabels,
                datasets: [{ data: serviceData, backgroundColor: ['#db2777', '#9333ea', '#2563eb', '#16a34a', '#f59e0b'], borderWidth: 0 }]
            },
            options: { responsive: true, plugins: { legend: { position: 'right' } } }
        });
    </script>
</x-admin-layout>