<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanHomeController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Cek status absensi hari ini
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        return view('karyawan.dashboard', compact('user', 'absensiHariIni'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('karyawan.profile', compact('user'));
    }
}
