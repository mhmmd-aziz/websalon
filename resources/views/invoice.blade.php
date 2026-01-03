<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->booking_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white; }
            .no-print { display: none; }
            .print-area { box-shadow: none; border: none; width: 100%; max-width: 100%; }
        }
        body { font-family: 'Courier New', Courier, monospace; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="print-area bg-white w-full max-w-sm p-6 shadow-xl rounded-lg border border-gray-200">
        
        {{-- Header Struk --}}
        <div class="text-center border-b-2 border-dashed border-gray-300 pb-4 mb-4">
            <h1 class="text-2xl font-bold uppercase tracking-wider text-gray-800">Beauty Salon</h1>
            <p class="text-xs text-gray-500">Jl. Cantik No. 123, Jakarta</p>
            <p class="text-xs text-gray-500">Telp: 0812-3456-7890</p>
        </div>

        {{-- Info Transaksi --}}
        <div class="mb-4 text-sm">
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">No. Order</span>
                <span class="font-bold">{{ $booking->booking_code }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Tanggal</span>
                <span>{{ $booking->booking_date->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Jam</span>
                <span>{{ $booking->booking_date->format('H:i') }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Pelanggan</span>
                <span>{{ substr($booking->user->name, 0, 15) }}</span>
            </div>
            @if($booking->employee)
            <div class="flex justify-between">
                <span class="text-gray-500">Stylist</span>
                <span>{{ substr($booking->employee->name, 0, 15) }}</span>
            </div>
            @endif
        </div>

        {{-- Detail Item --}}
        <div class="border-y-2 border-dashed border-gray-300 py-3 mb-4">
            <div class="flex justify-between font-bold text-gray-800 mb-1">
                <span>{{ $booking->service->name }}</span>
                <span>Rp {{ number_format($booking->service->price, 0, ',', '.') }}</span>
            </div>
            <div class="text-xs text-gray-500">
                Durasi: {{ $booking->service->duration_minutes }} Menit
            </div>
        </div>

        {{-- Total --}}
        <div class="flex justify-between items-center text-lg font-bold text-gray-900 mb-6">
            <span>TOTAL</span>
            <span>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
        </div>

        {{-- Footer --}}
        <div class="text-center text-xs text-gray-400">
            <p class="mb-2">Terima kasih atas kunjungan Anda!</p>
            <p>Simpan struk ini sebagai bukti pembayaran.</p>
        </div>

        {{-- Tombol Aksi (Hilang saat diprint) --}}
        <div class="no-print mt-8 space-y-2">
            <button onclick="window.print()" class="w-full bg-gray-800 text-white py-3 rounded-lg font-bold hover:bg-gray-700 transition">
                🖨️ Cetak Struk
            </button>
            <button onclick="window.close()" class="w-full bg-gray-200 text-gray-700 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                Tutup
            </button>
        </div>

    </div>

</body>
</html>