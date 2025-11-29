<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function absenHadir(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Cek sudah absen hadir hari ini?
        $cekAbsensiHadir = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->first();

        if ($cekAbsensiHadir) {
            return back()->with('error', 'Anda sudah absen hadir hari ini');
        }

        Absensi::create([
            'user_id' => $user->id,
            'status' => 'hadir',
            'jam_masuk' => Carbon::now()->format('H:i:s'),
            'tanggal' => $today,
        ]);

        return back()->with('success', 'Absen hadir berhasil tercatat');
    }

    public function absenPulang(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Cek sudah absen hadir hari ini?
        $absensiHadir = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('status', 'hadir')
            ->first();

        if (!$absensiHadir) {
            return back()->with('error', 'Anda harus absen hadir terlebih dahulu');
        }

        // Cek sudah absen pulang hari ini?
        $absensiPulang = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('status', 'pulang')
            ->first();

        if ($absensiPulang) {
            return back()->with('error', 'Anda sudah absen pulang hari ini');
        }

        Absensi::create([
            'user_id' => $user->id,
            'status' => 'pulang',
            'jam_pulang' => Carbon::now()->format('H:i:s'),
            'tanggal' => $today,
        ]);

        return back()->with('success', 'Absen pulang berhasil tercatat');
    }

    public function izin(Request $request)
    {
        $validated = $request->validate([
            'alasan_izin' => 'required|string',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        // Cek sudah izin hari ini?
        $cekIzin = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('status', 'izin')
            ->first();

        if ($cekIzin) {
            return back()->with('error', 'Anda sudah izin hari ini');
        }

        Absensi::create([
            'user_id' => $user->id,
            'status' => 'izin',
            'keterangan' => $validated['alasan_izin'],
            'tanggal' => $today,
        ]);

        return back()->with('success', 'Izin berhasil tercatat');
    }

    public function sakit(Request $request)
    {
        $validated = $request->validate([
            'alasan_sakit' => 'required|string',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        // Cek sudah sakit hari ini?
        $cekSakit = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->where('status', 'sakit')
            ->first();

        if ($cekSakit) {
            return back()->with('error', 'Anda sudah melaporkan sakit hari ini');
        }

        Absensi::create([
            'user_id' => $user->id,
            'status' => 'sakit',
            'keterangan' => $validated['alasan_sakit'],
            'tanggal' => $today,
        ]);

        return back()->with('success', 'Laporan sakit berhasil tercatat');
    }
}
