<x-admin-layout>
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <svg class="w-8 h-8 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            Input Tamu Walk-in (Datang Langsung)
        </h2>

        {{-- Alert Info --}}
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
            <p class="text-sm text-blue-700">
                <strong>Info:</strong> Fitur ini digunakan untuk tamu yang datang langsung ke toko. 
                Sistem akan otomatis mengurangi slot kursi online agar tidak terjadi bentrok jadwal.
            </p>
        </div>

        <form action="{{ route('admin.booking.store') }}" method="POST">
            @csrf

            {{-- Nama Tamu --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Tamu</label>
                <input type="text" name="customer_name" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500" required placeholder="Contoh: Ibu Ani">
            </div>

            {{-- Pilih Layanan --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Layanan</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($services as $service)
                    <label class="cursor-pointer">
                        <input type="radio" name="service_id" value="{{ $service->id }}" class="peer sr-only" required>
                        <div class="p-4 border rounded-lg peer-checked:bg-purple-50 peer-checked:border-purple-500 hover:bg-gray-50 transition">
                            <div class="font-bold text-gray-800">{{ $service->name }}</div>
                            <div class="text-xs text-gray-500">Rp {{ number_format($service->price) }} • {{ $service->duration_minutes }} Menit</div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Pilih Stylist (Hanya yang Online) --}}
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Stylist (Yang Sedang Online)</label>
                <select name="employee_id" class="shadow border rounded w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                    <option value="" disabled selected>-- Pilih Stylist --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }} (Status: Online)</option>
                    @endforeach
                </select>
                @if($employees->isEmpty())
                    <p class="text-red-500 text-xs mt-2 font-bold">⚠️ Tidak ada stylist yang online. Mohon minta stylist login dan klik 'Online' dulu.</p>
                @endif
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 font-bold hover:underline">Batal</a>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transform transition hover:scale-105">
                    Proses Transaksi & Masuk Antrian
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>