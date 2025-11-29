@extends('admin.layouts.app')

@section('title', 'Daftar Karyawan')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-4xl font-bold text-gray-900">Manajemen Karyawan</h2>
            <p class="text-gray-600 mt-1">Kelola data dan informasi karyawan</p>
        </div>
        <a href="{{ route('admin.karyawan.create') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 font-semibold shadow-lg transform transition hover:scale-105">
            ➕ Tambah Karyawan
        </a>
    </div>

    <!-- Tabel Karyawan -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-50 to-blue-100 border-b-2 border-blue-200">
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">No</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Foto</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Nama</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">No. Telepon</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Jabatan</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($karyawans as $key => $karyawan)
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ ($karyawans->currentPage() - 1) * $karyawans->perPage() + $key + 1 }}</td>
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
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $karyawan->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $karyawan->nomor_telepon }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-flex items-center gap-2 bg-blue-50 px-3 py-1 rounded-full text-blue-700 font-semibold text-xs">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                    {{ $karyawan->jabatan?->nama_jabatan ?? '—' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm flex gap-3">
                                <a href="{{ route('admin.karyawan.edit', $karyawan->id) }}" class="inline-flex items-center gap-2 bg-amber-50 text-amber-700 px-4 py-2 rounded-lg hover:bg-amber-100 font-semibold transition-colors">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.karyawan.destroy', $karyawan->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus karyawan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-2 bg-red-50 text-red-700 px-4 py-2 rounded-lg hover:bg-red-100 font-semibold transition-colors">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <p class="text-gray-500 font-semibold">👥 Tidak ada data karyawan</p>
                                    <p class="text-gray-400 text-sm">Tambahkan karyawan baru untuk memulai</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $karyawans->links() }}
    </div>
</div>
@endsection
