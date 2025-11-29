<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = User::where('role', 'karyawan')->with('jabatan')->paginate(10);
        return view('admin.karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        $jabatans = Jabatan::all();
        return view('admin.karyawan.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nomor_telepon' => 'required|string|max:15',
            'jabatan_id' => 'required|exists:jabatans,id',
            'password' => 'required|string|min:6|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['role'] = 'karyawan';
        $validated['password'] = Hash::make($validated['password']);

        // Handle file upload
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile'), $filename);
            $validated['foto_profil'] = 'uploads/profile/' . $filename;
        }

        User::create($validated);

        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit(User $karyawan)
    {
        if ($karyawan->role !== 'karyawan') {
            abort(404);
        }

        $jabatans = Jabatan::all();
        return view('admin.karyawan.edit', compact('karyawan', 'jabatans'));
    }

    public function update(Request $request, User $karyawan)
    {
        if ($karyawan->role !== 'karyawan') {
            abort(404);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $karyawan->id,
            'nomor_telepon' => 'required|string|max:15',
            'jabatan_id' => 'required|exists:jabatans,id',
            'password' => 'nullable|string|min:6|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        // Handle file upload
        if ($request->hasFile('foto_profil')) {
            // Delete old file
            if ($karyawan->foto_profil && file_exists(public_path($karyawan->foto_profil))) {
                unlink(public_path($karyawan->foto_profil));
            }

            $file = $request->file('foto_profil');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile'), $filename);
            $validated['foto_profil'] = 'uploads/profile/' . $filename;
        }

        $karyawan->update($validated);

        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil diperbarui');
    }

    public function destroy(User $karyawan)
    {
        if ($karyawan->role !== 'karyawan') {
            abort(404);
        }

        $karyawan->delete();
        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil dihapus');
    }
}
