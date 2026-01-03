<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    // Tampilkan Daftar Layanan
    public function index()
    {
        $services = Service::latest()->get();
        return view('admin.services.index', compact('services'));
    }

    // Simpan Layanan Baru
    public function store(Request $request)
    {
        // 1. Tampung hasil validasi ke variabel $data
        // validate() mengembalikan array data yang valid saja (tanpa _token)
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // 2. Gunakan $data untuk create
        Service::create($data);

        return redirect()->back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Update Layanan
    public function update(Request $request, $id) // Ubah parameter jadi $id agar lebih aman
    {
        $service = Service::findOrFail($id);

        // 1. Tampung hasil validasi ke variabel $data
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // 2. Gunakan $data untuk update (Otomatis membuang _token dan _method)
        $service->update($data);

        return redirect()->back()->with('success', 'Layanan berhasil diperbarui!');
    }

    // Hapus Layanan
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return redirect()->back()->with('success', 'Layanan berhasil dihapus!');
    }
}