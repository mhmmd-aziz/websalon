<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-pink-50 via-white to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">Sukses!</strong> {{ session('success') }}
                </div>
            @endif

            @if(session('wa_link'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r shadow-sm flex justify-between items-center animate-bounce">
                    <div>
                        <p class="font-bold text-green-700">Booking Berhasil Disimpan!</p>
                        <p class="text-sm text-green-600">Konfirmasi cepat ke admin via WhatsApp?</p>
                    </div>
                    <a href="{{ session('wa_link') }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-full flex items-center shadow transition transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        Chat Admin
                    </a>
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-gray-600">Selamat datang kembali di dashboard pelanggan.</p>
                </div>
                <a href="{{ route('user.booking.create') }}" class="bg-salon-600 hover:bg-salon-700 text-white font-bold py-3 px-6 rounded-full shadow-lg transform transition hover:scale-105 flex items-center">
                    <span class="text-xl mr-2">+</span> Booking Baru
                </a>
            </div>

            {{-- STATISTIK --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="text-gray-500 text-sm">Total Booking</div>
                    <div class="text-2xl font-bold text-gray-800">{{ $myBookings->count() }} Kali</div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="text-gray-500 text-sm">Booking Aktif</div>
                    <div class="text-2xl font-bold text-salon-600">
                        {{ $myBookings->whereIn('status', ['pending', 'confirmed', 'processing'])->count() }} Pesanan
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="text-gray-500 text-sm">Total Pengeluaran</div>
                    <div class="text-2xl font-bold text-gray-800">
                        Rp {{ number_format($myBookings->where('status', 'completed')->sum('total_price'), 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- TABEL RIWAYAT --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">Riwayat Pesanan Saya</h3>
                </div>

                @if($myBookings->isEmpty())
                    <div class="p-10 text-center">
                        <div class="inline-block p-4 rounded-full bg-gray-100 text-gray-400 mb-3">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <h4 class="text-gray-800 font-bold">Belum ada pesanan</h4>
                        <a href="{{ route('user.booking.create') }}" class="mt-4 inline-block text-salon-600 font-bold hover:underline">Buat Pesanan -></a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Layanan</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jadwal</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status & Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($myBookings as $booking)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-mono text-sm font-bold text-salon-600 bg-salon-50 px-2 py-1 rounded">
                                            {{ $booking->booking_code }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $booking->service->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $booking->service->duration_minutes }} Menit</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 font-medium">{{ $booking->booking_date->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-500">Jam {{ $booking->booking_date->format('H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($booking->status == 'pending')
                                            @if($booking->payment_proof)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    ⏳ Menunggu Verifikasi
                                                </span>
                                            @else
                                                {{-- KOMPONEN ALPINE: TIMER + MODAL (SIMPLE: TANPA PILIH BANK) --}}
                                                <div x-data="paymentSystem({ expiry: '{{ $booking->expires_at ? $booking->expires_at->toIso8601String() : '' }}' })">
                                                    
                                                    {{-- Timer di Tabel --}}
                                                    <div class="mb-2">
                                                        <template x-if="timeLeft">
                                                            <div class="text-xs text-red-600 font-bold bg-red-50 p-1.5 rounded text-center border border-red-200 animate-pulse">
                                                                ⏱ Sisa: <span x-text="timeLeft"></span>
                                                            </div>
                                                        </template>
                                                        <template x-if="hasExpired">
                                                            <div class="text-xs text-white bg-red-500 p-1 rounded text-center font-bold">Waktu Habis</div>
                                                        </template>
                                                    </div>

                                                    {{-- Tombol Buka Modal --}}
                                                    <template x-if="!hasExpired">
                                                        <button @click="openModal = true" class="text-xs bg-gradient-to-r from-salon-600 to-pink-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition transform hover:scale-105 w-full font-bold flex justify-center items-center gap-1">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                                            Upload Bukti
                                                        </button>
                                                    </template>

                                                    {{-- MODAL UPLOAD (FIXED & SIMPLE) --}}
                                                    <div x-show="openModal" style="display: none;" 
                                                         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm p-4 transition-opacity">
                                                        
                                                        <div @click.away="openModal = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all scale-100 flex flex-col">
                                                            
                                                            <div class="bg-gradient-to-r from-salon-500 to-pink-600 p-4 flex justify-between items-center text-white shrink-0">
                                                                <div>
                                                                    <h3 class="font-bold text-lg">📤 Upload Bukti</h3>
                                                                    <p class="text-xs text-white/80">
                                                                        Bank: 
                                                                        @if($booking->paymentMethod)
                                                                            {{ $booking->paymentMethod->bank_name }} ({{ $booking->paymentMethod->account_number }})
                                                                        @else
                                                                            Transfer Manual
                                                                        @endif
                                                                    </p>
                                                                </div>
                                                                <button @click="openModal = false" class="hover:bg-white/20 rounded-full p-1 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                                            </div>

                                                            <div class="p-6">
                                                                <form action="{{ route('user.booking.upload', $booking->id) }}" method="POST" enctype="multipart/form-data">
                                                                    @csrf @method('PUT')
                                                                    
                                                                    <div class="mb-4">
                                                                        <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition bg-gray-50 group">
                                                                            <input type="file" name="payment_proof" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required @change="previewImage">
                                                                            
                                                                            <div x-show="!imagePreviewUrl" class="text-gray-500">
                                                                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2 group-hover:text-salon-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                                                <span class="text-sm font-medium block">Klik untuk pilih foto</span>
                                                                            </div>

                                                                            <div x-show="imagePreviewUrl" style="display: none;" class="relative">
                                                                                <img :src="imagePreviewUrl" class="mx-auto max-h-48 rounded shadow-md object-contain">
                                                                                <p class="text-xs text-green-600 font-bold mt-2">✅ Foto Siap Upload</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <button type="submit" :disabled="!imagePreviewUrl" 
                                                                            :class="!imagePreviewUrl ? 'bg-gray-300 cursor-not-allowed' : 'bg-salon-600 hover:bg-salon-700 shadow-lg'"
                                                                            class="w-full py-3 rounded-xl font-bold text-white transition flex justify-center items-center gap-2">
                                                                        <span>Kirim Bukti</span>
                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @elseif($booking->status == 'confirmed')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">✅ Lunas (Siap Datang)</span>
                                        @elseif($booking->status == 'processing')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 animate-pulse">sedang Dikerjakan</span>
                                        @elseif($booking->status == 'completed')
                                            <div class="flex items-center gap-2">
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Selesai</span>
                                            </div>
                                        @elseif($booking->status == 'canceled')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">❌ Expired / Batal</span>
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
    </div>

    {{-- SCRIPT ALPINE JS: TIMER + PREVIEW --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('paymentSystem', ({ expiry }) => ({
                openModal: false,
                imagePreviewUrl: null,
                timeLeft: null,
                hasExpired: false,

                init() { this.startTimer(expiry); },

                startTimer(expiryDate) {
                    if (!expiryDate) return;
                    const updateTimer = () => {
                        const now = new Date().getTime();
                        const countDownDate = new Date(expiryDate).getTime();
                        const distance = countDownDate - now;

                        if (distance < 0) {
                            this.timeLeft = null;
                            this.hasExpired = true;
                            if(this.openModal) this.openModal = false;
                            return;
                        }

                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                        const fmtMin = minutes < 10 ? '0' + minutes : minutes;
                        const fmtSec = seconds < 10 ? '0' + seconds : seconds;
                        this.timeLeft = fmtMin + "m " + fmtSec + "s";
                    };
                    updateTimer(); 
                    setInterval(updateTimer, 1000); 
                },

                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => { this.imagePreviewUrl = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                }
            }));
        });
    </script>
</x-app-layout>