@extends('karyawan.layouts.app')

@section('title', 'Profil')

@section('content')
<div class="max-w-2xl">
    <h2 class="text-3xl font-bold text-gray-900 mb-6">Profil Saya</h2>

    <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
        <!-- Foto Profil -->
        <div class="mb-8 text-center">
            @if($user->foto_profil && file_exists(public_path($user->foto_profil)))
                <img src="{{ asset($user->foto_profil) }}" alt="Foto Profil" class="w-40 h-40 rounded-full mx-auto object-cover mb-4 shadow-lg border-4 border-blue-100">
            @else
                <div class="w-40 h-40 rounded-full mx-auto bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center text-white text-6xl mb-4 shadow-lg border-4 border-blue-100">
                    {{ substr($user->nama, 0, 1) }}
                </div>
            @endif
            <h3 class="text-3xl font-bold text-gray-900 mt-4">{{ $user->nama }}</h3>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="inline-flex items-center gap-2 bg-blue-50 px-4 py-2 rounded-full text-blue-700 font-semibold">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                    {{ $user->jabatan?->nama_jabatan ?? 'Jabatan tidak ditentukan' }}
                </span>
            </div>
        </div>

        <!-- Informasi Profil -->
        <div class="space-y-6 border-t pt-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-lg border border-blue-200">
                    <label class="block text-sm font-semibold text-blue-700 mb-2">📝 Nama</label>
                    <p class="text-gray-900 text-lg font-medium">{{ $user->nama }}</p>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-lg border border-green-200">
                    <label class="block text-sm font-semibold text-green-700 mb-2">✉️ Email</label>
                    <p class="text-gray-900 text-lg font-medium">{{ $user->email }}</p>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-lg border border-purple-200">
                    <label class="block text-sm font-semibold text-purple-700 mb-2">📞 Nomor Telepon</label>
                    <p class="text-gray-900 text-lg font-medium">{{ $user->nomor_telepon ?? '-' }}</p>
                </div>
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-4 rounded-lg border border-orange-200">
                    <label class="block text-sm font-semibold text-orange-700 mb-2">🏢 Jabatan</label>
                    <p class="text-gray-900 text-lg font-medium">{{ $user->jabatan?->nama_jabatan ?? '-' }}</p>
                </div>
            </div>

            <div class="border-t pt-6 flex gap-3">
                <a href="{{ route('karyawan.dashboard') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg transition-colors">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
