<?php

use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

// Drop tables if they exist
Schema::dropIfExists('absensis');
Schema::dropIfExists('users');
Schema::dropIfExists('jabatans');

// Create jabatans table
Schema::create('jabatans', function ($table) {
    $table->id();
    $table->string('nama_jabatan');
    $table->timestamps();
});

// Create users table
Schema::create('users', function ($table) {
    $table->id();
    $table->string('nama');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('nomor_telepon')->nullable();
    $table->foreignId('jabatan_id')->nullable()->constrained('jabatans')->onDelete('set null');
    $table->string('password');
    $table->enum('role', ['admin', 'karyawan'])->default('karyawan');
    $table->string('foto_profil')->nullable();
    $table->rememberToken();
    $table->timestamps();
});

// Create absensis table
Schema::create('absensis', function ($table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->enum('status', ['hadir', 'izin', 'sakit', 'pulang']);
    $table->time('jam_masuk')->nullable();
    $table->time('jam_pulang')->nullable();
    $table->text('keterangan')->nullable();
    $table->date('tanggal');
    $table->timestamps();

    $table->unique(['user_id', 'tanggal', 'status']);
});

// Seed test data
$jabatan_manager = Jabatan::create(['nama_jabatan' => 'Manager']);
$jabatan_staff = Jabatan::create(['nama_jabatan' => 'Staff']);
$jabatan_intern = Jabatan::create(['nama_jabatan' => 'Intern']);

User::create([
    'nama' => 'Admin',
    'email' => 'admin@example.com',
    'nomor_telepon' => '08123456789',
    'jabatan_id' => $jabatan_manager->id,
    'password' => bcrypt('password'),
    'role' => 'admin',
]);

User::create([
    'nama' => 'John Doe',
    'email' => 'karyawan@example.com',
    'nomor_telepon' => '08987654321',
    'jabatan_id' => $jabatan_staff->id,
    'password' => bcrypt('password'),
    'role' => 'karyawan',
]);

User::create([
    'nama' => 'Jane Smith',
    'email' => 'karyawan2@example.com',
    'nomor_telepon' => '08765432109',
    'jabatan_id' => $jabatan_intern->id,
    'password' => bcrypt('password'),
    'role' => 'karyawan',
]);

echo "Database seeded successfully!";
