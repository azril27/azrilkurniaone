@extends('admin.layouts.app')

@section('title', 'Daftar Jabatan')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-4xl font-bold text-gray-900">Manajemen Jabatan</h2>
            <p class="text-gray-600 mt-1">Kelola posisi dan departemen karyawan</p>
        </div>
        <a href="{{ route('admin.jabatan.create') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 font-semibold shadow-lg transform transition hover:scale-105">
            ➕ Tambah Jabatan
        </a>
    </div>

    <!-- Tabel Jabatan -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-50 to-blue-100 border-b-2 border-blue-200">
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">No</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Nama Jabatan</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($jabatans as $key => $jabatan)
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ ($jabatans->currentPage() - 1) * $jabatans->perPage() + $key + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                                    </div>
                                    <span class="font-semibold">{{ $jabatan->nama_jabatan }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm flex gap-3">
                                <a href="{{ route('admin.jabatan.edit', $jabatan->id) }}" class="inline-flex items-center gap-2 bg-amber-50 text-amber-700 px-4 py-2 rounded-lg hover:bg-amber-100 font-semibold transition-colors">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.jabatan.destroy', $jabatan->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus jabatan ini?')">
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
                            <td colspan="3" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <p class="text-gray-500 font-semibold">📭 Tidak ada data jabatan</p>
                                    <p class="text-gray-400 text-sm">Buat jabatan baru untuk memulai</p>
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
        {{ $jabatans->links() }}
    </div>
</div>
@endsection
