<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - {{ config('app.name', 'Salon') }}</title>
    
    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

{{-- BACKGROUND SAMA DENGAN USER (PINK-100) --}}
<body class="font-sans antialiased bg-gradient-to-br from-pink-100 via-pink-50 to-purple-100 min-h-screen">
    
    <div x-data="{ open: false }" class="flex h-screen overflow-hidden">
        
        {{-- SIDEBAR ADMIN (STYLE BARU) --}}
        <aside :class="open ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white/95 backdrop-blur border-r border-pink-200 transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex flex-col shadow-2xl">
            
            {{-- LOGO AREA (GAMBAR) --}}
            <div class="h-20 flex items-center justify-center border-b border-pink-100 bg-pink-50/50">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 w-auto" alt="Logo">
                    <span class="text-xl font-bold text-salon-600">Admin Panel</span>
                </a>
            </div>

            {{-- MENU NAVIGASI --}}
            <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-2">
                <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>

                {{-- 1. Dashboard --}}
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                {{-- 2. Kelola Layanan --}}
                <a href="{{ route('admin.services.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.services.*') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="font-medium">Kelola Layanan</span>
                </a>

                {{-- 3. Data Karyawan --}}
                <a href="{{ route('admin.employees.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.employees.*') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="font-medium">Data Karyawan</span>
                </a>

                {{-- 4. Metode Pembayaran --}}
                <a href="{{ route('admin.payments.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.payments.*') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span class="font-medium">Metode Pembayaran</span>
                </a>

                {{-- 5. Laporan Keuangan --}}
                <a href="{{ route('admin.reports.index') }}" 
                   class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.reports.*') ? 'bg-pink-600 text-white shadow-lg shadow-pink-300' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="font-medium">Laporan Keuangan</span>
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
            
            {{-- HEADER MOBILE (ADMIN) --}}
            <header class="flex items-center justify-between px-6 py-4 bg-white/80 backdrop-blur-md border-b border-pink-100 md:hidden z-10">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" class="h-8 w-auto">
                    <span class="text-lg font-bold text-salon-600">Admin Panel</span>
                </div>
                <button @click="open = !open" class="text-gray-500 focus:outline-none p-2 rounded-md hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>

            {{-- KONTEN --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 relative z-0">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative shadow-sm flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-bold">Sukses! {{ session('success') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
        
        {{-- Overlay Mobile --}}
        <div x-show="open" @click="open = false" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm md:hidden" style="display: none;"></div>
    </div>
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