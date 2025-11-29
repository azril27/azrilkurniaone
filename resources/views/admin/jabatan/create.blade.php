@extends('admin.layouts.app')

@section('title', 'Tambah Jabatan')

@section('content')
<div class="max-w-2xl">
    <div class="mb-8">
        <h2 class="text-4xl font-bold text-gray-900">Tambah Jabatan Baru</h2>
        <p class="text-gray-600 mt-1">Buat posisi kerja baru untuk karyawan</p>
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

        <form action="{{ route('admin.jabatan.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="nama_jabatan" class="block text-sm font-bold text-gray-700 mb-3">Nama Jabatan</label>
                <input type="text" id="nama_jabatan" name="nama_jabatan" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" value="{{ old('nama_jabatan') }}" placeholder="Contoh: Manager, Staff, Intern" required>
                @error('nama_jabatan')
                    <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 font-bold transition-all transform hover:scale-105 shadow-lg">
                    ✓ Simpan Jabatan
                </button>
                <a href="{{ route('admin.jabatan.index') }}" class="bg-gray-300 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-400 font-bold transition-all">
                    ← Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
