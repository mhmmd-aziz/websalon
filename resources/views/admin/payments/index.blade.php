<x-admin-layout>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Kelola Metode Pembayaran</h1>
        <p class="text-gray-600">Tambah atau hapus rekening tujuan transfer untuk pelanggan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- BAGIAN KIRI: FORM TAMBAH BANK BARU --}}
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-4">
                <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">➕ Tambah Rekening</h2>

                <form action="{{ route('admin.payments.store') }}" method="POST">
                    @csrf
                    
                    {{-- Nama Bank --}}
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Bank / E-Wallet</label>
                        <input type="text" name="bank_name" placeholder="Contoh: BCA / DANA" required
                               class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 transition">
                    </div>

                    {{-- Nomor Rekening --}}
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="account_number" placeholder="Contoh: 123-456-7890" required
                               class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 transition">
                    </div>

                    {{-- Atas Nama --}}
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Atas Nama</label>
                        <input type="text" name="account_holder" placeholder="Contoh: Salon Cantik Official" required
                               class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring focus:ring-purple-200 transition">
                    </div>

                    {{-- Warna Logo (Untuk Tampilan User) --}}
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Warna Logo (di Dashboard User)</label>
                        <div class="grid grid-cols-4 gap-2">
                            {{-- Pilihan Biru --}}
                            <label class="cursor-pointer">
                                <input type="radio" name="logo_color" value="blue" class="peer sr-only" checked>
                                <div class="h-10 w-full bg-blue-700 rounded-lg peer-checked:ring-4 peer-checked:ring-blue-300 transition flex items-center justify-center text-white text-xs font-bold">Blue</div>
                            </label>
                            {{-- Pilihan Orange --}}
                            <label class="cursor-pointer">
                                <input type="radio" name="logo_color" value="orange" class="peer sr-only">
                                <div class="h-10 w-full bg-orange-500 rounded-lg peer-checked:ring-4 peer-checked:ring-orange-300 transition flex items-center justify-center text-white text-xs font-bold">Orange</div>
                            </label>
                            {{-- Pilihan Hijau --}}
                            <label class="cursor-pointer">
                                <input type="radio" name="logo_color" value="green" class="peer sr-only">
                                <div class="h-10 w-full bg-green-600 rounded-lg peer-checked:ring-4 peer-checked:ring-green-300 transition flex items-center justify-center text-white text-xs font-bold">Green</div>
                            </label>
                            {{-- Pilihan Ungu --}}
                            <label class="cursor-pointer">
                                <input type="radio" name="logo_color" value="purple" class="peer sr-only">
                                <div class="h-10 w-full bg-purple-600 rounded-lg peer-checked:ring-4 peer-checked:ring-purple-300 transition flex items-center justify-center text-white text-xs font-bold">Purple</div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 rounded-lg shadow-lg transition transform active:scale-95">
                        Simpan Rekening
                    </button>
                </form>
            </div>
        </div>

        {{-- BAGIAN KANAN: TABEL DAFTAR BANK --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-800">Daftar Rekening Aktif</h2>
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">{{ $methods->count() }} Metode</span>
                </div>

                @if($methods->isEmpty())
                    <div class="p-8 text-center text-gray-500">
                        <p>Belum ada metode pembayaran.</p>
                        <p class="text-sm">Silakan tambah rekening di form sebelah kiri.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-white">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bank / E-Wallet</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Info Rekening</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($methods as $method)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            {{-- Preview Logo --}}
                                            <div class="flex-shrink-0 h-10 w-16 rounded flex items-center justify-center text-white text-xs font-bold shadow-sm"
                                                 style="background-color: {{ $method->logo_color == 'blue' ? '#1e40af' : ($method->logo_color == 'orange' ? '#f97316' : ($method->logo_color == 'green' ? '#16a34a' : '#9333ea')) }}">
                                                {{ $method->bank_name }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900">{{ $method->bank_name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 font-bold">{{ $method->account_number }}</div>
                                        <div class="text-xs text-gray-500">a.n {{ $method->account_holder }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <form action="{{ route('admin.payments.destroy', $method->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus metode ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-full text-xs font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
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
</x-admin-layout>