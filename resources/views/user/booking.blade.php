<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-pink-50 via-white to-purple-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Header --}}
            <div class="text-center mb-10">
                <h2 class="text-4xl font-bold text-gray-800 font-serif mb-2">Buat Jadwal Baru</h2>
                <p class="text-gray-500">Pilih layanan memanjakan diri Anda hari ini.</p>
            </div>

            <div class="bg-white overflow-hidden shadow-2xl rounded-3xl border border-pink-100 p-8 md:p-12 relative">
                
                {{-- Hiasan Blur --}}
                <div class="absolute top-0 right-0 w-32 h-32 bg-pink-100 rounded-full blur-3xl opacity-50 -mr-10 -mt-10 pointer-events-none"></div>

                <form action="{{ route('user.booking.store') }}" method="POST" enctype="multipart/form-data" x-data="bookingSystem()">
                    @csrf
                    {{-- Input Hidden untuk DateTime Gabungan --}}
                    <input type="hidden" name="booking_date" x-model="finalDateTime">

                    {{-- 1. PILIH LAYANAN (Radio Card) --}}
                    <div class="mb-10">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-sm font-bold">1</span>
                            Pilih Layanan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($services as $service)
                            <label class="cursor-pointer relative group">
                                <input type="radio" name="service_id" value="{{ $service->id }}" 
                                       @change="selectedService = '{{ $service->id }}'; fetchSlots()" 
                                       class="peer sr-only" required>
                                <div class="p-5 border-2 border-gray-100 rounded-2xl hover:border-pink-300 peer-checked:border-pink-500 peer-checked:bg-pink-50 transition-all duration-200">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-bold text-gray-800 text-lg group-hover:text-pink-600 transition">{{ $service->name }}</h4>
                                            <p class="text-sm text-gray-500 mt-1">{{ $service->duration_minutes }} Menit</p>
                                        </div>
                                        <span class="font-bold text-pink-600 bg-pink-100 px-3 py-1 rounded-lg text-sm">
                                            Rp {{ number_format($service->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                                {{-- Checkmark Icon --}}
                                <div class="absolute top-4 right-4 text-pink-600 opacity-0 peer-checked:opacity-100 transition-opacity transform scale-50 peer-checked:scale-100">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- 2. PILIH JADWAL (Tanggal & Jam) --}}
                    <div class="mb-10">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-sm font-bold">2</span>
                            Pilih Jadwal
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            {{-- Input Tanggal --}}
                            <div class="col-span-1">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Tanggal Kedatangan</label>
                                <input type="date" x-model="selectedDate" @change="fetchSlots()" 
                                       min="{{ date('Y-m-d') }}"
                                       class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 py-3 text-gray-700 bg-gray-50" required>
                            </div>

                            {{-- Pilihan Jam (Dynamic Grid) --}}
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-2">Jam Tersedia</label>
                                
                                <div x-show="isLoading" class="text-gray-500 italic py-4 flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5 text-pink-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Memuat jadwal...
                                </div>
                                <div x-show="!selectedDate || !selectedService" class="text-gray-400 italic py-4 bg-gray-50 rounded-xl text-center border border-dashed border-gray-300">
                                    Pilih layanan & tanggal dulu ya kak. 🌸
                                </div>
                                <div x-show="slots.length === 0 && selectedDate && !isLoading" class="text-red-400 italic py-4 hidden">
                                    Maaf, tidak ada jadwal tersedia.
                                </div>

                                {{-- Grid Slot --}}
                                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3" x-show="slots.length > 0">
                                    <template x-for="slot in slots" :key="slot.time">
                                        <button type="button" 
                                                @click="selectTime(slot.time)"
                                                :disabled="!slot.available"
                                                :class="{
                                                    'bg-gray-100 text-gray-400 cursor-not-allowed opacity-60': slot.status === 'expired' || slot.status === 'full',
                                                    'bg-white border border-gray-200 hover:border-pink-500 hover:text-pink-600 text-gray-700': slot.available && selectedTime !== slot.time,
                                                    'bg-pink-600 text-white border border-pink-600 shadow-md transform scale-105': selectedTime === slot.time
                                                }"
                                                class="py-2 px-1 rounded-lg text-sm font-bold transition-all duration-200 flex flex-col items-center justify-center h-16 w-full">
                                            <span x-text="slot.time"></span>
                                            <span class="text-[9px] font-normal uppercase mt-0.5" x-text="slot.status === 'expired' ? 'Lewat' : (slot.status === 'full' ? 'Penuh' : 'Bisa')"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. METODE PEMBAYARAN (WAJIB PILIH BANK) --}}
                    <div class="mb-10">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-sm font-bold">3</span>
                            Metode Pembayaran
                        </h3>
                        <div class="grid grid-cols-1 gap-3">
                            @foreach($paymentMethods as $bank)
                            <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-pink-50 hover:border-pink-300 transition bg-gray-50">
                                <input type="radio" name="payment_method_id" value="{{ $bank->id }}" class="w-5 h-5 text-pink-600 focus:ring-pink-500" required>
                                <div class="ml-4 flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-gray-800">{{ $bank->bank_name }}</span>
                                        <span class="text-xs bg-white border px-2 py-0.5 rounded text-gray-500">Transfer</span>
                                    </div>
                                    <p class="text-sm text-gray-600 font-mono mt-1">{{ $bank->account_number }}</p>
                                    <p class="text-xs text-gray-400 uppercase">a.n {{ $bank->account_holder }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. UPLOAD BUKTI (OPSIONAL) --}}
                    <div class="mb-10">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-sm font-bold">4</span>
                            Bukti Transfer (Opsional)
                        </h3>
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4 rounded-r-lg">
                            <p class="text-sm text-blue-700">
                                <strong>Info:</strong> Anda bisa upload bukti transfer sekarang, atau nanti melalui halaman Dashboard setelah booking dibuat.
                            </p>
                        </div>
                        <input type="file" name="payment_proof" accept="image/*" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2.5 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-pink-50 file:text-pink-700
                            hover:file:bg-pink-100
                            border border-gray-300 rounded-xl cursor-pointer bg-white focus:outline-none"
                        >
                    </div>

                    {{-- SUBMIT BUTTON --}}
                    <div class="border-t border-gray-100 pt-8 flex justify-end items-center gap-4">
                        <a href="{{ route('user.dashboard') }}" class="text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                        <button type="submit" :disabled="!finalDateTime" 
                                class="bg-gray-900 hover:bg-black disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-3.5 px-8 rounded-full shadow-xl transition transform hover:scale-105 flex items-center gap-2">
                            <span>Konfirmasi Booking</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPT ALPINEJS UNTUK LOGIKA JADWAL --}}
    <script>
        function bookingSystem() {
            return {
                selectedService: null,
                selectedDate: '',
                selectedTime: null,
                finalDateTime: '',
                slots: [],
                isLoading: false,

                fetchSlots() {
                    if (!this.selectedService || !this.selectedDate) return;
                    
                    this.isLoading = true;
                    this.slots = [];
                    this.selectedTime = null;
                    this.finalDateTime = '';

                    // Panggil API Backend (Pastikan route api ini ada)
                    fetch(`/api/check-availability?date=${this.selectedDate}&service_id=${this.selectedService}`)
                        .then(response => response.json())
                        .then(data => {
                            this.slots = data;
                            this.isLoading = false;
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            this.isLoading = false;
                        });
                },

                selectTime(time) {
                    this.selectedTime = time;
                    // Format DateTime untuk disimpan ke DB: YYYY-MM-DD HH:MM
                    this.finalDateTime = this.selectedDate + ' ' + time;
                }
            }
        }
    </script>
</x-app-layout>