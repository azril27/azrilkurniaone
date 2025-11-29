@extends('admin.layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <h2 class="text-4xl font-bold text-gray-900">Edit Karyawan</h2>
        <p class="text-gray-600 mt-1">Perbarui data karyawan dan foto profil</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                <p class="text-red-700 font-semibold mb-2">⚠️ Terjadi kesalahan:</p>
                <ul class="list-disc list-inside text-red-600 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- Foto Section -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border-2 border-dashed border-blue-300">
                        <div class="flex flex-col items-center">
                            <input type="file" id="foto_profil" name="foto_profil" accept="image/*" class="hidden" onchange="previewImage(event)">
                            <label for="foto_profil" class="cursor-pointer">
                                <div id="preview" class="w-40 h-40 bg-white rounded-full flex items-center justify-center overflow-hidden shadow-lg">
                                    @if($karyawan->foto_profil && file_exists(public_path($karyawan->foto_profil)))
                                        <img src="{{ asset($karyawan->foto_profil) }}" class="w-full h-full object-cover" alt="Profile">
                                    @else
                                        <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    @endif
                                </div>
                            </label>
                            <p class="text-sm text-gray-600 mt-4 text-center">Klik untuk ganti foto</p>
                            <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 2MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Form Fields Section -->
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <label for="nama" class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" value="{{ old('nama', $karyawan->nama) }}" required>
                        @error('nama')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" value="{{ old('email', $karyawan->email) }}" required>
                        @error('email')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="nomor_telepon" class="block text-sm font-bold text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="text" id="nomor_telepon" name="nomor_telepon" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" value="{{ old('nomor_telepon', $karyawan->nomor_telepon) }}" required>
                        @error('nomor_telepon')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="jabatan_id" class="block text-sm font-bold text-gray-700 mb-2">Jabatan</label>
                        <select id="jabatan_id" name="jabatan_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $jabatan)
                                <option value="{{ $jabatan->id }}" {{ old('jabatan_id', $karyawan->jabatan_id) == $jabatan->id ? 'selected' : '' }}>
                                    {{ $jabatan->nama_jabatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('jabatan_id')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Password Section -->
            <div class="bg-gray-50 rounded-xl p-6 mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Akun Login</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-2">Password Baru (Opsional)</label>
                        <input type="password" id="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="Kosongkan jika tidak diubah">
                        @error('password')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" placeholder="Konfirmasi password">
                        @error('password_confirmation')
                            <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 font-bold transition-all transform hover:scale-105 shadow-lg">
                    ✓ Perbarui Karyawan
                </button>
                <a href="{{ route('admin.karyawan.index') }}" class="bg-gray-300 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-400 font-bold transition-all">
                    ← Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">`;
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
