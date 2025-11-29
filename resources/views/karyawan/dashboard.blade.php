@extends('karyawan.layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-6">
            <!-- Foto Profil -->
            <div>
                @if(auth()->user()->foto_profil && file_exists(public_path(auth()->user()->foto_profil)))
                    <img src="{{ asset(auth()->user()->foto_profil) }}" alt="Foto Profil" class="w-24 h-24 rounded-full object-cover shadow-lg border-4 border-blue-200">
                @else
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center text-white text-4xl shadow-lg border-4 border-blue-200">
                        {{ substr(auth()->user()->nama, 0, 1) }}
                    </div>
                @endif
            </div>
            <!-- Info Singkat -->
            <div>
                <h2 class="text-4xl font-bold text-gray-900">Halo, {{ auth()->user()->nama }}! 👋</h2>
                <p class="text-gray-600 mt-1">Kelola kehadiran Anda</p>
                <div class="flex items-center gap-2 mt-3">
                    <span class="inline-flex items-center gap-2 bg-blue-50 px-3 py-1 rounded-full text-blue-700 font-semibold text-sm">
                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                        {{ auth()->user()->jabatan?->nama_jabatan ?? 'Posisi tidak ditentukan' }}
                    </span>
                    <a href="{{ route('karyawan.profile') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Lihat Profil →</a>
                </div>
            </div>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500">{{ now()->format('d F Y') }}</p>
            <p class="text-xs text-gray-400">{{ now()->format('H:i') }}</p>
        </div>
    </div>

    <!-- Status Absensi Hari Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        @php
            $statusAbsen = $absensiHariIni?->status ?? null;
        @endphp

        <!-- Tombol Absen Hadir -->
        <div class="group bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-8 border border-blue-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Absen Hadir</h3>
                    <p class="text-sm text-gray-600 mt-1">Catat waktu kehadiran Anda</p>
                </div>
                <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    ✓
                </div>
            </div>
            @if($statusAbsen === 'hadir')
                <div class="p-4 bg-white border-l-4 border-blue-500 rounded-lg">
                    <p class="text-blue-700 font-semibold">✓ Sudah Absen</p>
                    <p class="text-blue-600 text-sm mt-1">Jam masuk: <strong>{{ $absensiHariIni->jam_masuk }}</strong></p>
                </div>
            @else
                <form action="{{ route('karyawan.absen-hadir') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4 rounded-lg hover:from-blue-700 hover:to-blue-800 font-bold text-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                        📍 Absen Hadir Sekarang
                    </button>
                </form>
            @endif
        </div>

        <!-- Tombol Absen Pulang -->
        <div class="group bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 p-8 border border-green-200">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Absen Pulang</h3>
                    <p class="text-sm text-gray-600 mt-1">Catat waktu kepulangan Anda</p>
                </div>
                <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    👋
                </div>
            </div>
            @if($statusAbsen === 'pulang')
                <div class="p-4 bg-white border-l-4 border-green-500 rounded-lg">
                    <p class="text-green-700 font-semibold">✓ Sudah Pulang</p>
                    <p class="text-green-600 text-sm mt-1">Jam pulang: <strong>{{ $absensiHariIni->jam_pulang }}</strong></p>
                </div>
            @elseif($statusAbsen === 'hadir')
                <form action="{{ route('karyawan.absen-pulang') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-4 rounded-lg hover:from-green-700 hover:to-green-800 font-bold text-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                        🚪 Absen Pulang Sekarang
                    </button>
                </form>
            @else
                <div class="p-4 bg-gray-100 rounded-lg border border-gray-300">
                    <p class="text-gray-600 font-semibold">⏳ Belum Bisa</p>
                    <p class="text-gray-500 text-sm mt-1">Absen hadir terlebih dahulu</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Form Izin & Sakit -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Form Izin -->
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl shadow-lg border border-yellow-200 p-8 group hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Lapor Izin</h3>
                    <p class="text-sm text-gray-600 mt-1">Beritahu jika tidak bisa hadir</p>
                </div>
                <div class="w-12 h-12 bg-yellow-200 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    📋
                </div>
            </div>
            @if($statusAbsen === 'izin')
                <div class="p-4 bg-white border-l-4 border-yellow-500 rounded-lg">
                    <p class="text-yellow-700 font-semibold">✓ Izin Tercatat</p>
                    <p class="text-yellow-600 text-sm mt-1">Alasan: {{ $absensiHariIni->keterangan }}</p>
                </div>
            @else
                <form action="{{ route('karyawan.izin') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="alasan_izin" class="block text-sm font-bold text-gray-700 mb-2">Alasan Izin</label>
                        <textarea id="alasan_izin" name="alasan_izin" class="w-full px-4 py-3 border border-yellow-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" rows="4" placeholder="Jelaskan alasan Anda tidak bisa hadir..." required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-yellow-600 to-yellow-700 text-white px-6 py-3 rounded-lg hover:from-yellow-700 hover:to-yellow-800 font-bold transition-all duration-200 transform hover:scale-105 shadow-lg">
                        📤 Kirim Izin
                    </button>
                </form>
            @endif
        </div>

        <!-- Form Sakit -->
        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl shadow-lg border border-red-200 p-8 group hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Lapor Sakit</h3>
                    <p class="text-sm text-gray-600 mt-1">Beritahu jika sedang sakit</p>
                </div>
                <div class="w-12 h-12 bg-red-200 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                    🤒
                </div>
            </div>
            @if($statusAbsen === 'sakit')
                <div class="p-4 bg-white border-l-4 border-red-500 rounded-lg">
                    <p class="text-red-700 font-semibold">✓ Sakit Tercatat</p>
                    <p class="text-red-600 text-sm mt-1">Keterangan: {{ $absensiHariIni->keterangan }}</p>
                </div>
            @else
                <form action="{{ route('karyawan.sakit') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="alasan_sakit" class="block text-sm font-bold text-gray-700 mb-2">Keterangan Sakit</label>
                        <textarea id="alasan_sakit" name="alasan_sakit" class="w-full px-4 py-3 border border-red-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent" rows="4" placeholder="Jelaskan keluhan Anda..." required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-lg hover:from-red-700 hover:to-red-800 font-bold transition-all duration-200 transform hover:scale-105 shadow-lg">
                        📤 Kirim Sakit
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
