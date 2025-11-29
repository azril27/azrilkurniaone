# Website Absensi - Laravel 12

Sistem absensi karyawan berbasis web menggunakan Laravel 12 dengan dashboard admin dan employee portal.

## 🚀 Fitur Utama

### Admin Panel
- **Dashboard Statistic**: Menampilkan statistik harian jumlah karyawan hadir, izin, sakit, dan pulang
- **CRUD Jabatan**: Kelola posisi/jabatan karyawan
- **CRUD Karyawan**: Kelola data karyawan dengan pembuatan akun otomatis
- **Monitoring Absensi**: Lihat status absensi semua karyawan dalam tabel real-time

### Employee Portal
- **Dashboard Absensi**: Interface untuk absen hadir dan pulang
- **Lapor Izin & Sakit**: Kirim laporan izin atau sakit dengan alasan
- **Profil**: Lihat data profil pribadi
- **Status Absensi**: Lihat status absensi hari ini

## 📋 Requirements

- PHP 8.2+
- MySQL/MariaDB
- Composer
- Node.js (opsional, untuk asset bundling)

## ⚙️ Instalasi

### Opsi 1: Menggunakan Setup Script (Recommended)
```bash
# Windows
setup.bat

# Linux/Mac
bash setup.sh
```

### Opsi 2: Manual Setup
```bash
# 1. Clone/Copy project
cd azrilabsen

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database di .env
# DB_HOST=localhost
# DB_DATABASE=absensi_db
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Run migrations
php artisan migrate

# 6. Seed test data
php artisan db:seed

# 7. Jalankan server
php artisan serve
```

## 🔐 Test Credentials

### Admin Account
```
Email: admin@example.com
Password: password
```

### Employee Accounts
```
Email: karyawan@example.com
Password: password

Email: karyawan2@example.com
Password: password
```

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── Admin/AdminController.php
│   │   ├── Admin/JabatanController.php
│   │   ├── Admin/KaryawanController.php
│   │   ├── AbsensiController.php
│   │   └── KaryawanHomeController.php
│   └── Middleware/
│       ├── IsAdmin.php
│       └── IsKaryawan.php
├── Models/
│   ├── User.php
│   ├── Jabatan.php
│   └── Absensi.php
└── Providers/

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2024_11_29_000001_create_jabatans_table.php
│   └── 2024_11_29_000002_create_absensis_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/
└── views/
    ├── auth/login.blade.php
    ├── admin/
    │   ├── layouts/app.blade.php
    │   ├── dashboard.blade.php
    │   ├── jabatan/
    │   │   ├── index.blade.php
    │   │   ├── create.blade.php
    │   │   └── edit.blade.php
    │   └── karyawan/
    │       ├── index.blade.php
    │       ├── create.blade.php
    │       └── edit.blade.php
    └── karyawan/
        ├── layouts/app.blade.php
        ├── dashboard.blade.php
        └── profile.blade.php

routes/
└── web.php
```

## 🗄️ Database Schema

### users table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| nama | STRING | Nama karyawan |
| email | STRING | Email unique |
| nomor_telepon | STRING | Phone number |
| jabatan_id | BIGINT FK | Reference ke jabatans |
| password | STRING | Hashed password |
| role | ENUM | 'admin' atau 'karyawan' |
| foto_profil | STRING | Path ke foto profil |
| created_at | TIMESTAMP | Created date |
| updated_at | TIMESTAMP | Updated date |

### jabatans table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| nama_jabatan | STRING | Nama posisi |
| created_at | TIMESTAMP | Created date |
| updated_at | TIMESTAMP | Updated date |

### absensis table
| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| user_id | BIGINT FK | Reference ke users |
| status | ENUM | 'hadir', 'izin', 'sakit', 'pulang' |
| jam_masuk | TIME | Waktu masuk |
| jam_pulang | TIME | Waktu pulang |
| keterangan | TEXT | Alasan izin/sakit |
| tanggal | DATE | Tanggal absensi |
| created_at | TIMESTAMP | Created date |
| updated_at | TIMESTAMP | Updated date |

## 🔗 API Routes

### Authentication
- `GET /login` - Show login form
- `POST /login` - Process login
- `POST /logout` - Logout (requires auth)

### Admin Routes (prefix: `/admin`)
- `GET /dashboard` - Admin dashboard
- `GET /jabatan` - List jabatan
- `GET /jabatan/create` - Show create form
- `POST /jabatan` - Store jabatan
- `GET /jabatan/{id}/edit` - Show edit form
- `PUT /jabatan/{id}` - Update jabatan
- `DELETE /jabatan/{id}` - Delete jabatan
- `GET /karyawan` - List karyawan
- `GET /karyawan/create` - Show create form
- `POST /karyawan` - Store karyawan
- `GET /karyawan/{id}/edit` - Show edit form
- `PUT /karyawan/{id}` - Update karyawan
- `DELETE /karyawan/{id}` - Delete karyawan

### Employee Routes (prefix: `/karyawan`)
- `GET /dashboard` - Employee dashboard
- `GET /profile` - Show profile
- `POST /absen-hadir` - Clock in
- `POST /absen-pulang` - Clock out
- `POST /izin` - Submit leave request
- `POST /sakit` - Submit sick leave

## 🎨 UI/UX

- **Frontend**: Blade templates dengan Tailwind CSS
- **Design**: Clean, minimal, dan user-friendly
- **Responsive**: Mobile-friendly design
- **Icons**: Emoji untuk visual indicators

## 🔒 Security Features

- Password hashing dengan bcrypt
- CSRF protection di semua forms
- Role-based middleware protection
- Session management
- Input validation
- SQL injection prevention (Eloquent ORM)

## 📝 Business Logic

### Absensi Rules
1. Setiap karyawan hanya bisa absen hadir satu kali per hari
2. Absen pulang hanya muncul setelah absen hadir
3. Tidak bisa absen izin atau sakit jika sudah absen hadir/pulang
4. Admin dapat melihat semua absensi karyawan

### Admin Panel Rules
1. Admin hanya bisa akses `/admin/*` routes
2. Admin dapat melakukan CRUD pada jabatan dan karyawan
3. Saat membuat karyawan, akun login otomatis dibuat
4. Password default harus di-hash

### Employee Rules
1. Karyawan hanya bisa akses `/karyawan/*` routes
2. Karyawan dapat melihat profil dan status absensi
3. Karyawan dapat submit izin/sakit dengan alasan

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL/MariaDB sudah running
- Check .env file untuk DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- Run `php artisan migrate`

### Migration Error
- Clear cache: `php artisan cache:clear`
- Fresh migrate: `php artisan migrate:fresh --seed`

### Login Not Working
- Check database seeders sudah dijalankan
- Pastikan password di database sudah di-hash
- Clear browser cookies/cache

## 🚀 Production Deployment

Sebelum deploy ke production:

```bash
# Set production environment
APP_ENV=production
APP_DEBUG=false

# Run optimization
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Setup SSL certificate
# Configure web server (Apache/Nginx)
# Setup database backup strategy
# Monitor logs and performance
```

## 📞 Support

Untuk bantuan atau pertanyaan, silakan lihat dokumentasi Laravel di https://laravel.com/docs

## 📄 License

Project ini terbuka untuk penggunaan umum.

---

**Happy Coding! 🚀**
