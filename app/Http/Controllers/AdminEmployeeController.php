<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminEmployeeController extends Controller
{
    // Tampilkan Daftar Karyawan
    public function index()
    {
        $employees = User::where('role', 'employee')->latest()->get();
        return view('admin.employees.index', compact('employees'));
    }

    // Simpan Karyawan Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'employee',
            'is_available' => false,
        ]);

        return redirect()->back()->with('success', 'Akun karyawan berhasil dibuat!');
    }

    // Update Data Karyawan (INI YANG TADI HILANG)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            // Validasi email unik, tapi abaikan email milik user ini sendiri
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8', // Boleh kosong
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            // Cek apakah checkbox dicentang (mengirim value 'true') atau tidak
            'is_available' => $request->has('is_available') ? true : false,
        ];

        // Hanya update password jika admin mengisi kolom password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Data karyawan diperbarui!');
    }

    // Hapus Karyawan
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Data karyawan berhasil dihapus!');
    }
}