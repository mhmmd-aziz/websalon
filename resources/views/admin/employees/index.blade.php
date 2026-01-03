<x-admin-layout>
    <div x-data="{ 
        editOpen: false, 
        editAction: '', 
        editName: '', 
        editEmail: '', 
        editPhone: '', 
        editStatus: false,
        createOpen: false 
    }">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Karyawan</h2>
            
            {{-- Tombol Tambah --}}
            <button @click="createOpen = true" class="bg-salon-600 hover:bg-salon-700 text-white font-bold py-2 px-4 rounded shadow flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Tambah Karyawan
            </button>
        </div>

        {{-- TABEL KARYAWAN --}}
        <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($employees as $employee)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-salon-100 rounded-full flex items-center justify-center text-salon-600 font-bold">
                                    {{ substr($employee->name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-gray-900">{{ $employee->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $employee->email }}</div>
                                    <div class="text-xs text-gray-500">{{ $employee->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($employee->is_available)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                            {{-- TOMBOL EDIT --}}
                            <button @click="
                                editOpen = true;
                                editAction = '{{ route('admin.employees.update', $employee->id) }}';
                                editName = '{{ addslashes($employee->name) }}';
                                editEmail = '{{ $employee->email }}';
                                editPhone = '{{ $employee->phone }}';
                                editStatus = {{ $employee->is_available ? 'true' : 'false' }};
                            " class="text-indigo-600 hover:text-indigo-900 font-bold">Edit</button>

                            <span class="text-gray-300">|</span>

                            <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Hapus permanen?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- MODAL CREATE --}}
        <div x-show="createOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
                <div class="inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full z-50">
                    <form action="{{ route('admin.employees.store') }}" method="POST">
                        @csrf
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Tambah Karyawan</h3>
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">Nama</label><input type="text" name="name" class="border rounded w-full py-2 px-3" required></div>
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">Email</label><input type="email" name="email" class="border rounded w-full py-2 px-3" required></div>
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">HP</label><input type="text" name="phone" class="border rounded w-full py-2 px-3" required></div>
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">Password</label><input type="text" name="password" class="border rounded w-full py-2 px-3" value="password123" required></div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-salon-600 text-white hover:bg-salon-700 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                            <button @click="createOpen = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT --}}
        <div x-show="editOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
                <div class="inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full z-50">
                    <form :action="editAction" method="POST">
                        @csrf @method('PUT')
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                            <h3 class="text-lg font-medium text-indigo-600 mb-4">Edit Data Karyawan</h3>
                            
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">Nama</label><input type="text" name="name" x-model="editName" class="border rounded w-full py-2 px-3" required></div>
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">Email</label><input type="email" name="email" x-model="editEmail" class="border rounded w-full py-2 px-3" required></div>
                            <div class="mb-3"><label class="block text-sm font-bold mb-1">HP</label><input type="text" name="phone" x-model="editPhone" class="border rounded w-full py-2 px-3" required></div>
                            
                            <div class="mb-3 bg-yellow-50 p-3 rounded">
                                <label class="block text-sm font-bold mb-1 text-yellow-800">Ganti Password (Opsional)</label>
                                <input type="text" name="password" class="border rounded w-full py-2 px-3" placeholder="Kosongkan jika tidak ingin ubah">
                            </div>

                            <div class="mb-3">
                                <label class="inline-flex items-center mt-3">
                                    <input type="checkbox" name="is_available" class="form-checkbox h-5 w-5 text-salon-600" x-model="editStatus">
                                    <span class="ml-2 text-gray-700">Status Aktif / Bisa Menerima Job</span>
                                </label>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">Update</button>
                            <button @click="editOpen = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>