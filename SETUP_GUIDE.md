# Website Absensi - Setup Guide

## Daftar Test User

Gunakan akun berikut untuk login:

### Admin Account
- Email: `admin@example.com`
- Password: `password`

### Employee Accounts
1. John Doe (Staff)
   - Email: `karyawan@example.com`
   - Password: `password`

2. Jane Smith (Intern)
   - Email: `karyawan2@example.com`
   - Password: `password`

## Setup Database

Jalankan perintah berikut untuk setup database:

```bash
# Run migrations
php artisan migrate

# Run seeders untuk membuat test data
php artisan db:seed

# Atau jika ingin reset database:
php artisan migrate:fresh --seed
```

## Struktur Project

### Database Tables
1. **users** - Data karyawan dan admin
   - id
   - nama
   - email
   - nomor_telepon
   - jabatan_id
   - password
   - role (admin/karyawan)
   - foto_profil (opsional)
   - timestamps

2. **jabatans** - Posisi/Jabatan
   - id
   - nama_jabatan
   - timestamps

3. **absensis** - Rekam absensi
   - id
   - user_id
   - status (hadir/izin/sakit/pulang)
   - jam_masuk
   - jam_pulang
   - keterangan
   - tanggal
   - timestamps

### Routes

#### Admin Routes
- `/login` - Halaman login
- `/admin/dashboard` - Dashboard dengan statistik harian
- `/admin/jabatan` - CRUD Jabatan
- `/admin/karyawan` - CRUD Karyawan
- `/logout` - Logout

#### Employee Routes
- `/karyawan/dashboard` - Dashboard absensi
- `/karyawan/profile` - Profil karyawan
- `/logout` - Logout

### Controllers

1. **AdminController** - Dashboard admin
2. **JabatanController** - CRUD Jabatan
3. **KaryawanController** - CRUD Karyawan
4. **AbsensiController** - Absensi, izin, sakit
5. **KaryawanHomeController** - Dashboard dan profile karyawan
6. **LoginController** - Authentication

### Models
- User
- Jabatan
- Absensi

### Middleware
- `admin` - Hanya admin yang bisa akses
- `karyawan` - Hanya karyawan yang bisa akses

## Fitur Utama

### Admin Panel
- **Dashboard**: Statistik harian (hadir, izin, sakit, pulang)
- **Daftar Karyawan**: Table karyawan dengan status absensi hari ini
- **CRUD Jabatan**: Tambah, edit, hapus jabatan
- **CRUD Karyawan**: Tambah, edit, hapus karyawan dengan pembuatan akun otomatis

### Employee Panel
- **Absensi**: Button absen hadir & pulang
- **Izin**: Lapor izin dengan alasan
- **Sakit**: Lapor sakit dengan alasan
- **Profil**: Lihat data profil

## Catatan Penting

1. Password harus di-hash sebelum disimpan ke database
2. Setiap karyawan hanya bisa absen hadir satu kali per hari
3. Absen pulang hanya muncul setelah karyawan absen hadir
4. Admin hanya bisa akses `/admin/*`
5. Karyawan hanya bisa akses `/karyawan/*`
6. Redirect otomatis ke login jika belum autentikasi
7. Redirect berdasarkan role setelah login berhasil

## Styling
- Menggunakan Tailwind CSS (dari CDN)
- Responsive design
- Clean dan modern UI
