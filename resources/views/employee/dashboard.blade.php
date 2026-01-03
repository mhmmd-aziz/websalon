<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-pink-50 via-white to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Header Greeting --}}
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}! ✂️</h2>
                    <p class="text-gray-600">Semangat bekerja hari ini.</p>
                </div>
                
                {{-- Status Online/Offline (Opsional, jika fitur toggle ada) --}}
                <div class="flex items-center gap-3">
                    <form action="{{ route('employee.toggleAvailability') }}" method="POST">
                        @csrf @method('PUT')
                        <button type="submit" class="px-4 py-2 rounded-full font-bold text-sm shadow transition {{ Auth::user()->is_available ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                            {{ Auth::user()->is_available ? '🟢 Online' : '⛔ Istirahat' }}
                        </button>
                    </form>

                    <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-pink-100 flex items-center gap-3">
                        <div class="p-2 bg-pink-100 rounded-full text-pink-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold">Komisi Bulan Ini</p>
                            {{-- PERBAIKAN VARIABEL DISINI: $monthlyCommission --}}
                            <p class="text-xl font-bold text-gray-800">Rp {{ number_format($monthlyCommission, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm">
                    <strong class="font-bold">Sukses!</strong> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm">
                    <strong class="font-bold">Error!</strong> {{ session('error') }}
                </div>
            @endif

            {{-- 1. PEKERJAAN AKTIF (SEDANG DIKERJAKAN) --}}
            @if($activeJob)
                <div class="mb-10">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2 animate-pulse">
                        🔥 Sedang Dikerjakan
                    </h3>
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl shadow-xl p-6 text-white transform hover:scale-[1.01] transition duration-300">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="text-2xl font-bold mb-1">{{ $activeJob->service->name }}</h4>
                                <p class="opacity-90 flex items-center gap-2">
                                    <span class="bg-white/20 px-2 py-0.5 rounded text-sm">{{ $activeJob->booking_code }}</span>
                                    <span>• Pelanggan: <strong>{{ $activeJob->user->name }}</strong></span>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs opacity-75 uppercase font-bold">Mulai Jam</p>
                                <p class="text-lg font-mono">{{ $activeJob->updated_at->format('H:i') }}</p>
                            </div>
                        </div>

                        <hr class="border-white/20 my-6">

                        <div class="flex justify-between items-center">
                            <p class="text-sm opacity-90 italic">Jangan lupa senyum! 😊</p>
                            <form action="{{ route('employee.job.finish', $activeJob->id) }}" method="POST">
                                @csrf @method('PUT')
                                <button type="submit" onclick="return confirm('Yakin pekerjaan sudah selesai?')" 
                                        class="bg-white text-purple-700 hover:bg-gray-100 font-bold py-3 px-8 rounded-full shadow-lg transition flex items-center gap-2">
                                    ✅ Selesaikan Pekerjaan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 2. ANTRIAN TUGAS (CONFIRMED) --}}
            <div class="mb-10">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    📋 Antrian Tugas ({{ $queue->count() }})
                </h3>

                @if($queue->isEmpty() && !$activeJob)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                        <div class="inline-block p-4 bg-green-50 rounded-full text-green-500 mb-3">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h4 class="text-gray-800 font-bold">Semua beres!</h4>
                        <p class="text-gray-500 text-sm">Belum ada tugas baru masuk.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($queue as $task)
                        <div class="bg-white rounded-2xl shadow border border-gray-100 p-5 hover:shadow-md transition">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $task->service->name }}</h4>
                                    <p class="text-xs text-gray-500">{{ $task->booking_code }}</p>
                                </div>
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">
                                    {{ $task->booking_date->format('H:i') }}
                                </span>
                            </div>
                            
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs">👤</div>
                                <div class="text-sm">
                                    <p class="font-bold text-gray-700">{{ $task->user->name }}</p>
                                    <p class="text-xs text-gray-400">Menunggu...</p>
                                </div>
                            </div>

                            {{-- Tombol Mulai (Hanya aktif jika tidak ada job aktif) --}}
                            @if(!$activeJob)
                                <form action="{{ route('employee.job.start', $task->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit" class="w-full bg-salon-600 hover:bg-salon-700 text-white font-bold py-2 px-4 rounded-lg shadow transition flex justify-center items-center gap-2">
                                        ▶️ Mulai Kerjakan
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full bg-gray-100 text-gray-400 font-bold py-2 px-4 rounded-lg cursor-not-allowed border border-gray-200">
                                    ⏳ Selesaikan yg aktif dulu
                                </button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 3. RIWAYAT SELESAI HARI INI --}}
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-4 text-opacity-70">Riwayat Hari Ini</h3>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    @if($completedToday->isEmpty())
                        <p class="p-6 text-gray-500 text-center text-sm">Belum ada riwayat pekerjaan hari ini.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Layanan</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Komisi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($completedToday as $done)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $done->updated_at->format('H:i') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                            {{ $done->service->name }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $done->user->name }}
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-bold text-green-600">
                                            + Rp {{ number_format($done->employee_commission, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>