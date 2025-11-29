<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        // Statistik harian
        $stats = [
            'hadir' => Absensi::whereDate('tanggal', $today)->where('status', 'hadir')->count(),
            'izin' => Absensi::whereDate('tanggal', $today)->where('status', 'izin')->count(),
            'sakit' => Absensi::whereDate('tanggal', $today)->where('status', 'sakit')->count(),
            'pulang' => Absensi::whereDate('tanggal', $today)->where('status', 'pulang')->count(),
        ];

        // Daftar karyawan dengan status hari ini
        $karyawans = User::where('role', 'karyawan')
            ->with(['jabatan', 'absensis' => function($query) use ($today) {
                $query->whereDate('tanggal', $today);
            }])
            ->get();

        return view('admin.dashboard', compact('stats', 'karyawans'));
    }
}
