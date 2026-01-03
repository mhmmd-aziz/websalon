<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Beauty Salon') }} - Salon Kecantikan Premium</title>
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        primary: {
                            50: '#fdf2f8', 100: '#fce7f3', 200: '#fbcfe8', 300: '#f9a8d4',
                            400: '#f472b6', 500: '#ec407a', 600: '#db2777', 700: '#be185d',
                            800: '#9d174d', 900: '#831843',
                        }
                    },
                    animation: {
                        blob: "blob 7s infinite",
                    },
                    keyframes: {
                        blob: {
                            "0%": { transform: "translate(0px, 0px) scale(1)" },
                            "33%": { transform: "translate(30px, -50px) scale(1.1)" },
                            "66%": { transform: "translate(-20px, 20px) scale(0.9)" },
                            "100%": { transform: "translate(0px, 0px) scale(1)" },
                        },
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-text {
            background: linear-gradient(135deg, #ec407a 0%, #ab47bc 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .btn-shine { position: relative; overflow: hidden; }
        .btn-shine::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); transition: left 0.5s;
        }
        .btn-shine:hover::before { left: 100%; }
    </style>
</head>
<body class="antialiased bg-white text-gray-800 overflow-x-hidden">

    {{-- NAVBAR --}}
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto group-hover:scale-110 transition duration-300" alt="Logo">
                    <span class="text-2xl font-bold text-primary-600 tracking-tight font-serif">Beauty Salon</span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-primary-600 transition font-medium">Beranda</a>
                    <a href="#services" class="text-gray-600 hover:text-primary-600 transition font-medium">Layanan</a>
                    
                    @auth
                        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : (Auth::user()->role === 'employee' ? route('employee.dashboard') : route('user.dashboard')) }}" 
                           class="text-primary-700 font-bold hover:underline">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-red-500 font-medium transition ml-4">Logout</button>
                        </form>
                    @else
                        <button onclick="showLoginModal()" class="text-gray-700 hover:text-primary-600 transition font-medium">Login</button>
                        <button onclick="showRegisterModal()" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-full font-bold shadow-lg shadow-primary-200 transition transform hover:-translate-y-0.5 btn-shine">
                            Daftar Member
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section id="home" class="relative min-h-screen flex items-center pt-20 overflow-hidden bg-gradient-to-br from-pink-50 via-white to-purple-50">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[600px] h-[600px] bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 left-0 -ml-20 -mt-20 w-[600px] h-[600px] bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                {{-- KIRI: TEKS --}}
                <div class="text-center lg:text-left z-10 order-2 lg:order-1">
                    <span class="inline-block py-1 px-3 rounded-full bg-primary-100 text-primary-700 text-xs font-bold tracking-wider mb-6 uppercase border border-primary-200">
                        ✨ Salon Kecantikan #1 Terpercaya
                    </span>
                    <h1 class="text-5xl lg:text-7xl font-bold text-gray-900 leading-[1.1] mb-6 font-serif">
                        Manjakan Diri <br>
                        <span class="gradient-text">Pancarkan Aura.</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Nikmati perawatan Nails, Spa, Eyelash, dan Hair Treatment terbaik. 
                        Ditangani oleh stylist profesional dengan kenyamanan premium.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        @auth
                            <a href="{{ route('user.booking.create') }}" class="bg-gray-900 hover:bg-black text-white px-8 py-4 rounded-full font-bold text-lg shadow-xl transition transform hover:scale-105 btn-shine">
                                📅 Booking Sekarang
                            </a>
                        @else
                            <button onclick="showRegisterModal()" class="bg-gray-900 hover:bg-black text-white px-8 py-4 rounded-full font-bold text-lg shadow-xl transition transform hover:scale-105 btn-shine">
                                📅 Booking Sekarang
                            </button>
                            <button onclick="document.getElementById('services').scrollIntoView()" class="px-8 py-4 rounded-full font-bold text-gray-700 border-2 border-gray-200 hover:border-gray-900 hover:bg-gray-50 transition">
                                Lihat Layanan
                            </button>
                        @endauth
                    </div>

                    <div class="mt-10 flex items-center justify-center lg:justify-start gap-6 text-sm font-medium text-gray-500">
                        <div class="flex items-center gap-2">
                            <span class="text-green-500 text-xl">✓</span> Stylist Ahli
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-green-500 text-xl">✓</span> Produk Premium
                        </div>
                    </div>
                </div>

                {{-- KANAN: GAMBAR KOLASE --}}
                <div class="relative z-10 order-1 lg:order-2">
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl border-8 border-white transform rotate-2 hover:rotate-0 transition duration-500 group">
                        <img src="{{ asset('images/collage.jpeg') }}" alt="Salon Collage" class="w-full h-auto object-cover transform group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 bg-white/95 backdrop-blur px-5 py-4 rounded-2xl shadow-lg flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="bg-green-100 p-2 rounded-full text-green-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-bold uppercase">Rating</p>
                                    <p class="text-lg font-bold text-gray-900">4.9/5.0 ⭐</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Pelanggan Puas</p>
                                <p class="font-bold text-primary-600">1k+</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -z-10 top-10 -right-10 w-full h-full border-4 border-primary-200 rounded-[2.5rem] hidden lg:block"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- INFO SECTION (STATUS BUKA/TUTUP) --}}
    @php
        // LOGIKA STATUS BUKA/TUTUP (09:00 - 20:00)
        $currentHour = now()->hour; // Jam Server (WIB jika config benar)
        $isOpen = $currentHour >= 9 && $currentHour < 20; 
    @endphp

    <section class="bg-white py-12 relative z-20 -mt-10 mx-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-3 gap-6 shadow-xl rounded-3xl bg-white p-4 border border-gray-100">
                
                {{-- KARTU 1: STATUS SAAT INI (REAL-TIME) --}}
                <div class="p-6 {{ $isOpen ? 'bg-green-50 border-green-100' : 'bg-gray-50 border-gray-100' }} rounded-2xl border text-center transition-colors">
                    @if($isOpen)
                        <div class="text-5xl mb-2 animate-pulse">🟢</div>
                        <p class="text-green-700 font-bold text-xl uppercase tracking-wider">Sedang Buka</p>
                        <p class="text-xs text-green-600 mt-1">Silakan datang atau booking!</p>
                    @else
                        <div class="text-5xl mb-2 grayscale">🔴</div>
                        <p class="text-gray-600 font-bold text-xl uppercase tracking-wider">Sedang Tutup</p>
                        <p class="text-xs text-gray-400 mt-1">Buka kembali besok 09:00</p>
                    @endif
                </div>

                {{-- KARTU 2: JAM BUKA --}}
                <div class="p-6 bg-white rounded-2xl border border-gray-100 text-center">
                    <div class="text-4xl font-bold text-gray-800 mb-2 font-serif">09:00</div>
                    <p class="text-gray-600 font-medium">Jam Buka</p>
                    <p class="text-xs text-gray-400 mt-1">Senin - Minggu</p>
                </div>

                {{-- KARTU 3: JAM TUTUP --}}
                <div class="p-6 bg-white rounded-2xl border border-gray-100 text-center">
                    <div class="text-4xl font-bold text-gray-800 mb-2 font-serif">20:00</div>
                    <p class="text-gray-600 font-medium">Jam Tutup</p>
                    <p class="text-xs text-gray-400 mt-1">Last Order 19:00</p>
                </div>

            </div>
        </div>
    </section>

    {{-- SERVICES SECTION --}}
    <section id="services" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-primary-600 font-bold tracking-wider uppercase text-sm">Treatment Menu</span>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 font-serif">Layanan Eksklusif</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-primary-600 to-purple-400 mx-auto mt-6 rounded-full"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="group bg-white rounded-3xl shadow-sm hover:shadow-2xl transition duration-300 overflow-hidden flex flex-col border border-gray-100">
                    <div class="bg-gradient-to-br from-primary-50 to-purple-50 h-48 flex items-center justify-center text-7xl group-hover:scale-110 transition duration-500">
                        @if(Str::contains($service->name, 'Hair')) 💇‍♀️
                        @elseif(Str::contains($service->name, 'Manicure')) 💅
                        @elseif(Str::contains($service->name, 'Pedicure')) 🦶
                        @elseif(Str::contains($service->name, 'Facial')) ✨
                        @elseif(Str::contains($service->name, 'Makeup')) 💄
                        @else 🌸 @endif
                    </div>
                    <div class="p-8 flex-1 flex flex-col justify-between relative">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2 font-serif">{{ $service->name }}</h3>
                            <p class="text-gray-500 mb-4 text-sm leading-relaxed">{{ $service->description }}</p>
                        </div>
                        <div class="flex justify-between items-end mt-6 pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">Harga Mulai</p>
                                <span class="text-xl font-bold text-primary-600">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ $service->duration_minutes }} menit
                                </p>
                            </div>
                            @auth
                                <a href="{{ route('user.booking.create', ['service_id' => $service->id]) }}" class="bg-gray-900 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-primary-600 transition shadow-lg">➜</a>
                            @else
                                <button onclick="showRegisterModal()" class="bg-gray-900 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-primary-600 transition shadow-lg">➜</button>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-2xl font-bold font-serif mb-4">Beauty Salon</h2>
            <div class="flex justify-center gap-6 mb-8 text-gray-400">
                <a href="#" class="hover:text-primary-400 transition">Instagram</a>
                <a href="#" class="hover:text-primary-400 transition">WhatsApp</a>
                <a href="#" class="hover:text-primary-400 transition">Lokasi</a>
            </div>
            <p class="text-gray-500 text-sm">© {{ date('Y') }} Beauty Salon. All rights reserved.</p>
        </div>
    </footer>

    {{-- MODAL LOGIN & REGISTER --}}
    <div id="loginModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 transition-all opacity-0">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden scale-95 transition-all transform duration-300" id="loginCard">
            <div class="bg-gradient-to-r from-primary-600 to-purple-700 p-6 text-white relative">
                <div class="flex justify-between items-center relative z-10">
                    <h3 class="text-2xl font-bold font-serif">Welcome Back!</h3>
                    <button onclick="closeLoginModal()" class="text-white/80 hover:text-white text-2xl">&times;</button>
                </div>
            </div>
            <form method="POST" action="{{ route('login') }}" class="p-8">
                @csrf
                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:border-primary-500 outline-none">
                </div>
                <div class="mb-8">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:border-primary-500 outline-none">
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white py-3.5 rounded-xl font-bold hover:bg-primary-600 transition duration-300">Masuk Sekarang</button>
                <div class="mt-6 text-center text-sm text-gray-500">
                    Belum punya akun? <button type="button" onclick="switchToRegister()" class="text-primary-600 font-bold hover:underline">Daftar Member</button>
                </div>
            </form>
        </div>
    </div>

    <div id="registerModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-[100] p-4 transition-all opacity-0">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden scale-95 transition-all transform duration-300 max-h-[90vh] overflow-y-auto" id="registerCard">
            <div class="bg-gradient-to-r from-primary-600 to-purple-700 p-6 text-white sticky top-0 z-10">
                <div class="flex justify-between items-center">
                    <h3 class="text-2xl font-bold font-serif">Buat Akun Baru</h3>
                    <button onclick="closeRegisterModal()" class="text-white/80 hover:text-white text-2xl">&times;</button>
                </div>
            </div>
            <form method="POST" action="{{ route('register') }}" class="p-8">
                @csrf
                <div class="mb-5"><label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama Lengkap</label><input type="text" name="name" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none"></div>
                <div class="mb-5"><label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Email</label><input type="email" name="email" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none"></div>
                <div class="mb-5"><label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">No. WhatsApp</label><input type="text" name="phone" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none"></div>
                <div class="mb-5"><label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Password</label><input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none"></div>
                <div class="mb-8"><label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Konfirmasi Password</label><input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl outline-none"></div>
                <button type="submit" class="w-full bg-primary-600 text-white py-3.5 rounded-xl font-bold hover:bg-primary-700 transition duration-300">Daftar Sekarang</button>
                <div class="mt-6 text-center text-sm text-gray-500">Sudah punya akun? <button type="button" onclick="switchToLogin()" class="text-primary-600 font-bold hover:underline">Login disini</button></div>
            </form>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script>
        function openModalAnim(modalId, cardId) {
            const modal = document.getElementById(modalId);
            const card = document.getElementById(cardId);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => { modal.classList.remove('opacity-0'); card.classList.remove('scale-95'); card.classList.add('scale-100'); }, 10);
        }
        function closeModalAnim(modalId, cardId) {
            const modal = document.getElementById(modalId);
            const card = document.getElementById(cardId);
            modal.classList.add('opacity-0');
            card.classList.remove('scale-100');
            card.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
        }
        function showLoginModal() { openModalAnim('loginModal', 'loginCard'); }
        function closeLoginModal() { closeModalAnim('loginModal', 'loginCard'); }
        function showRegisterModal() { openModalAnim('registerModal', 'registerCard'); }
        function closeRegisterModal() { closeModalAnim('registerModal', 'registerCard'); }
        function switchToRegister() { closeLoginModal(); setTimeout(showRegisterModal, 300); }
        function switchToLogin() { closeRegisterModal(); setTimeout(showLoginModal, 300); }
    </script>
</body>
</html>