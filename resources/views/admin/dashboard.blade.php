@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<style>
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .animated-bg {
        background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
    }
</style>

<div class="mb-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-4xl font-bold text-gray-900">Azril Admin</h2>
            <p class="text-gray-600 mt-1">Pantau status kehadiran karyawan hari ini</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500">{{ now()->format('d F Y') }}</p>
            <p class="text-xs text-gray-400">{{ now()->format('H:i') }}</p>
        </div>
    </div>

    <!-- Statistik Harian - Grid dengan Background Animated -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Hadir - Animated Blue -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="animated-bg absolute inset-0 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
            <div class="bg-gradient-to-br from-blue-50 via-blue-100 to-blue-150 border-l-4 border-blue-500 p-6 rounded-xl relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Hadir</p>
                        <p class="text-4xl font-bold text-blue-600 mt-2">{{ $stats['hadir'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Orang</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-300 to-blue-400 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform shadow-lg">
                        ✓
                    </div>
                </div>
            </div>
        </div>

        <!-- Izin - Animated Yellow -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-r from-yellow-200 to-orange-200 opacity-0 group-hover:opacity-10 transition-opacity duration-300 rounded-xl"></div>
            <div class="bg-gradient-to-br from-yellow-50 via-yellow-100 to-yellow-150 border-l-4 border-yellow-500 p-6 rounded-xl relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Izin</p>
                        <p class="text-4xl font-bold text-yellow-600 mt-2">{{ $stats['izin'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Orang</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-300 to-orange-300 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform shadow-lg">
                        📋
                    </div>
                </div>
            </div>
        </div>

        <!-- Sakit - Animated Red -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-r from-red-200 to-pink-200 opacity-0 group-hover:opacity-10 transition-opacity duration-300 rounded-xl"></div>
            <div class="bg-gradient-to-br from-red-50 via-red-100 to-red-150 border-l-4 border-red-500 p-6 rounded-xl relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Sakit</p>
                        <p class="text-4xl font-bold text-red-600 mt-2">{{ $stats['sakit'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Orang</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-300 to-pink-300 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform shadow-lg">
                        🤒
                    </div>
                </div>
            </div>
        </div>

        <!-- Pulang - Animated Green -->
        <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
            <div class="absolute inset-0 bg-gradient-to-r from-green-200 to-emerald-200 opacity-0 group-hover:opacity-10 transition-opacity duration-300 rounded-xl"></div>
            <div class="bg-gradient-to-br from-green-50 via-green-100 to-green-150 border-l-4 border-green-500 p-6 rounded-xl relative">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Sudah Pulang</p>
                        <p class="text-4xl font-bold text-green-600 mt-2">{{ $stats['pulang'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Orang</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-green-300 to-emerald-300 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform shadow-lg">
                        👋
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Absensi Hari Ini - Improved -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-6 border-b border-gray-200 bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white">Daftar Absensi Hari Ini</h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-300">
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Foto</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">👤 Nama</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">🏢 Jabatan</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">✉️ Email</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">📊 Status</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">⏰ Jam Masuk</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">🚪 Jam Pulang</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">📝 Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($karyawans as $karyawan)
                        @php
                            $absensi = $karyawan->absensis->first();
                            $statusColor = match($absensi?->status ?? 'belum') {
                                'hadir' => 'bg-blue-100 text-blue-800 font-semibold',
                                'izin' => 'bg-yellow-100 text-yellow-800 font-semibold',
                                'sakit' => 'bg-red-100 text-red-800 font-semibold',
                                'pulang' => 'bg-green-100 text-green-800 font-semibold',
                                default => 'bg-gray-100 text-gray-800',
                            };
                            $statusText = match($absensi?->status ?? 'belum') {
                                'hadir' => 'Hadir',
                                'izin' => 'Izin',
                                'sakit' => 'Sakit',
                                'pulang' => 'Pulang',
                                default => 'Belum Absen',
                            };
                        @endphp
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm">
                                @if($karyawan->foto_profil && file_exists(public_path($karyawan->foto_profil)))
                                    <img src="{{ asset($karyawan->foto_profil) }}" alt="{{ $karyawan->nama }}" class="w-12 h-12 rounded-full object-cover shadow-md">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center text-white font-bold shadow-md">
                                        {{ substr($karyawan->nama, 0, 1) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $karyawan->nama }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $karyawan->jabatan?->nama_jabatan ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $karyawan->email }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusColor }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($absensi?->jam_masuk)
                                    <span class="bg-blue-50 px-3 py-1 rounded text-blue-700 font-medium">{{ $absensi->jam_masuk }}</span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($absensi?->jam_pulang)
                                    <span class="bg-green-50 px-3 py-1 rounded text-green-700 font-medium">{{ $absensi->jam_pulang }}</span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $absensi?->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data karyawan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
