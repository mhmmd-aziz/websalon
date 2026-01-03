<x-admin-layout>
    {{-- Main Container dengan Alpine Data untuk Edit --}}
    <div x-data="{ 
        editOpen: false, 
        editAction: '', 
        editName: '', 
        editPrice: '', 
        editDuration: '', 
        editDesc: '',
        openCreate: false 
    }">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Paket Layanan</h2>
            
            {{-- Tombol Tambah --}}
            <button @click="openCreate = true" class="bg-salon-600 hover:bg-salon-700 text-white font-bold py-2 px-4 rounded shadow flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Layanan
            </button>
        </div>

        {{-- TABEL LAYANAN --}}
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Layanan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($services as $service)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">{{ $service->name }}</div>
                            <div class="text-xs text-gray-500">{{ Str::limit($service->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $service->duration_minutes }} Menit</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                            
                            {{-- TOMBOL EDIT (Isi data ke Alpine) --}}
                            <button @click="
                                editOpen = true; 
                                editAction = '{{ route('admin.services.update', $service->id) }}';
                                editName = '{{ addslashes($service->name) }}';
                                editPrice = '{{ $service->price }}';
                                editDuration = '{{ $service->duration_minutes }}';
                                editDesc = '{{ addslashes($service->description) }}';
                            " class="text-indigo-600 hover:text-indigo-900 font-bold">Edit</button>

                            <span class="text-gray-300">|</span>

                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- MODAL CREATE (TAMBAH) --}}
        <div x-show="openCreate" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 text-center">
                <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
                <div class="inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full z-50">
                    <form action="{{ route('admin.services.store') }}" method="POST">
                        @csrf
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Layanan</h3>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Nama</label><input type="text" name="name" class="border rounded w-full py-2 px-3" required></div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div><label class="block text-gray-700 text-sm font-bold mb-2">Harga</label><input type="number" name="price" class="border rounded w-full py-2 px-3" required></div>
                                <div><label class="block text-gray-700 text-sm font-bold mb-2">Durasi (Menit)</label><input type="number" name="duration_minutes" class="border rounded w-full py-2 px-3" required></div>
                            </div>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label><textarea name="description" class="border rounded w-full py-2 px-3"></textarea></div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-salon-600 text-base font-medium text-white hover:bg-salon-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                            <button @click="openCreate = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT --}}
        <div x-show="editOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 text-center">
                <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
                <div class="inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full z-50">
                    <form :action="editAction" method="POST">
                        @csrf 
                        @method('PUT')
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                            <h3 class="text-lg font-medium text-salon-600 mb-4">Edit Layanan</h3>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Nama</label><input type="text" name="name" x-model="editName" class="border rounded w-full py-2 px-3" required></div>
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div><label class="block text-gray-700 text-sm font-bold mb-2">Harga</label><input type="number" name="price" x-model="editPrice" class="border rounded w-full py-2 px-3" required></div>
                                <div><label class="block text-gray-700 text-sm font-bold mb-2">Durasi (Menit)</label><input type="number" name="duration_minutes" x-model="editDuration" class="border rounded w-full py-2 px-3" required></div>
                            </div>
                            <div class="mb-4"><label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label><textarea name="description" x-model="editDesc" class="border rounded w-full py-2 px-3"></textarea></div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">Update</button>
                            <button @click="editOpen = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>