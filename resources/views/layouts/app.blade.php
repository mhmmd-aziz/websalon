<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Beauty Salon') }}</title>
    
    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-pink-100 via-pink-50 to-purple-100 min-h-screen">
    
    <div x-data="{ open: false }" class="flex h-screen overflow-hidden">
        
        {{-- SIDEBAR (KIRI) --}}
        <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white/95 backdrop-blur border-r border-pink-200 transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex flex-col shadow-2xl">
            
            {{-- LOGO AREA --}}
            <div class="h-20 flex items-center justify-center border-b border-pink-100 bg-pink-50/50">
                <a href="/" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 w-auto" alt="Logo">
                    <span class="text-xl font-bold text-salon-600">Beauty Salon</span>
                </a>
            </div>

            {{-- MENU NAVIGASI (Logika Karyawan vs User) --}}
            <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-2">
                
                {{-- A. JIKA KARYAWAN (STYLIST) --}}
                @if(Auth::user()->role === 'employee')
                    <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Area Staff</p>
                    
                    {{-- Dashboard Karyawan --}}
                    <a href="{{ route('employee.dashboard') }}" 
                       class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('employee.dashboard') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span class="font-medium">Tugas Saya</span>
                    </a>
                
                {{-- B. JIKA USER (PELANGGAN) --}}
                @else
                    <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Menu Pelanggan</p>

                    {{-- Dashboard User --}}
                    <a href="{{ route('user.dashboard') }}" 
                       class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('user.dashboard') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    {{-- Booking Baru --}}
                    <a href="{{ route('user.booking.create') }}" 
                       class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('user.booking.create') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        <span class="font-medium">Booking Baru</span>
                    </a>
                @endif

                {{-- PROFILE (UNTUK SEMUA) --}}
               <a href="{{ route('profile.edit') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('profile.edit') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="font-medium">Edit Profil</span>
                </a>

            </nav>

            {{-- TOMBOL LOGOUT --}}
            <div class="p-4 border-t border-pink-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT WRAPPER --}}
        <div class="flex-1 flex flex-col overflow-hidden relative">
            
            {{-- HEADER MOBILE (Hanya muncul di HP) --}}
            <header class="flex items-center justify-between px-6 py-4 bg-white/80 backdrop-blur-md border-b border-pink-100 md:hidden z-10">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 w-auto">
                    <span class="text-lg font-bold text-salon-600">Beauty Salon</span>
                </div>
                <button @click="open = !open" class="text-gray-500 focus:outline-none p-2 rounded-md hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>

            {{-- KONTEN UTAMA --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 relative z-0">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative shadow-sm flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative shadow-sm flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold">{{ session('error') }}</span>
                    </div>
                @endif

                {{-- Slot Halaman --}}
                {{ $slot }}
            </main>
        </div>

        {{-- Overlay untuk Mobile saat menu terbuka --}}
        <div x-show="open" @click="open = false" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm md:hidden" style="display: none;"></div>
    </div>

    @stack('modals')
    @livewireScripts
    {{-- SWEETALERT 2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. KONFIGURASI TOAST (Notifikasi Kecil di Pojok)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            iconColor: 'white',
            customClass: {
                popup: 'colored-toast'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // 2. DETEKSI FLASH MESSAGE DARI LARAVEL
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}",
                background: '#10B981', // Warna Hijau Emerald
                color: '#fff'
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}",
                background: '#EF4444', // Warna Merah
                color: '#fff'
            });
        @endif

        // 3. FUNGSI KONFIRMASI GLOBAL (Untuk Tombol Delete/Action)
        function confirmAction(formId, message = 'Apakah Anda yakin?', confirmText = 'Ya, Lanjutkan!') {
            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#db2777', // Warna Pink Salon
                cancelButtonColor: '#6b7280',  // Warna Abu
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal',
                background: '#fff url(/images/pattern.png)', // Opsional: Background pattern
                backdrop: `
                    rgba(219, 39, 119, 0.1) 
                    left top 
                    no-repeat
                `
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            })
        }
    </script>
</body>
</html>