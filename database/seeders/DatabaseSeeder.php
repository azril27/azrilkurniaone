<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jabatan;
use App\Models\Absensi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Jabatans
        $manager = Jabatan::create(['nama_jabatan' => 'Manager']);
        $staff = Jabatan::create(['nama_jabatan' => 'Staff']);
        $intern = Jabatan::create(['nama_jabatan' => 'Intern']);

        // Create Admin User
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@example.com',
            'nomor_telepon' => '08123456789',
            'jabatan_id' => $manager->id,
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Karyawan Users
        $karyawan1 = User::create([
            'nama' => 'John Doe',
            'email' => 'karyawan@example.com',
            'nomor_telepon' => '08987654321',
            'jabatan_id' => $staff->id,
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $karyawan2 = User::create([
            'nama' => 'Jane Smith',
            'email' => 'karyawan2@example.com',
            'nomor_telepon' => '08765432109',
            'jabatan_id' => $intern->id,
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        // Create sample attendance data for today
        Absensi::create([
            'user_id' => $karyawan1->id,
            'status' => 'hadir',
            'jam_masuk' => '08:00:00',
            'tanggal' => Carbon::today(),
        ]);

        Absensi::create([
            'user_id' => $karyawan2->id,
            'status' => 'izin',
            'keterangan' => 'Sakit kepala',
            'tanggal' => Carbon::today(),
        ]);
    }
}
