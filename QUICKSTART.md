# Website Absensi - Quick Start Guide

Selamat! Project Website Absensi sudah 100% siap digunakan.

## ⚡ Quick Start (5 Menit)

### Step 1: Setup Database

**Windows:**
```bash
setup.bat
```

**Linux/Mac:**
```bash
bash setup.sh
```

**Manual:**
```bash
php artisan migrate
php artisan db:seed
```

### Step 2: Jalankan Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### Step 3: Login

Buka browser ke `http://localhost:8000/login`

**Test Credentials:**
- **Admin**: admin@example.com / password
- **Employee**: karyawan@example.com / password

## 📚 Documentation

- **SETUP_GUIDE.md** - Panduan lengkap setup
- **README_PROJECT.md** - Dokumentasi project komprehensif
- **API_DOCUMENTATION.md** - Dokumentasi routes dan API
- **PROJECT_CHECKLIST.md** - Checklist fitur yang sudah complete

## 🎯 Key Features

### Admin Panel (`/admin`)
- Dashboard dengan statistik harian
- CRUD Jabatan
- CRUD Karyawan
- Monitoring absensi semua karyawan

### Employee Portal (`/karyawan`)
- Dashboard absensi
- Tombol absen hadir/pulang
- Form lapor izin & sakit
- Halaman profil

## 🗂️ File Structure

```
app/
├── Http/Controllers/
│   ├── Auth/LoginController.php
│   ├── Admin/AdminController.php
│   ├── Admin/JabatanController.php
│   ├── Admin/KaryawanController.php
│   ├── AbsensiController.php
│   └── KaryawanHomeController.php
├── Models/
│   ├── User.php
│   ├── Jabatan.php
│   └── Absensi.php
└── Http/Middleware/
    ├── IsAdmin.php
    └── IsKaryawan.php

resources/views/
├── auth/login.blade.php
├── admin/
│   ├── layouts/app.blade.php
│   ├── dashboard.blade.php
│   ├── jabatan/ (create, index, edit)
│   └── karyawan/ (create, index, edit)
└── karyawan/
    ├── layouts/app.blade.php
    ├── dashboard.blade.php
    └── profile.blade.php

database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_jabatans_table.php
│   └── create_absensis_table.php
└── seeders/
    └── DatabaseSeeder.php

routes/
└── web.php
```

## 🔐 Default Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Employee 1 | karyawan@example.com | password |
| Employee 2 | karyawan2@example.com | password |

## 🚀 Key Routes

### Authentication
- `GET /login` - Login page
- `POST /login` - Process login
- `POST /logout` - Logout

### Admin Routes
- `GET /admin/dashboard` - Dashboard
- `GET /admin/jabatan` - List jabatan
- `GET /admin/karyawan` - List karyawan

### Employee Routes
- `GET /karyawan/dashboard` - Dashboard
- `GET /karyawan/profile` - Profile
- `POST /karyawan/absen-hadir` - Clock in
- `POST /karyawan/absen-pulang` - Clock out
- `POST /karyawan/izin` - Leave request
- `POST /karyawan/sakit` - Sick leave

## 💡 Tips

1. **First Time?**
   - Login dengan admin account
   - Buat beberapa jabatan
   - Buat beberapa karyawan
   - Login sebagai karyawan untuk test absensi

2. **Customize Data?**
   - Edit `database/seeders/DatabaseSeeder.php`
   - Update jabatan dan karyawan
   - Run `php artisan migrate:fresh --seed`

3. **Add Features?**
   - Create controller: `php artisan make:controller FeatureController`
   - Create model: `php artisan make:model FeatureName`
   - Create migration: `php artisan make:migration create_features_table`

4. **Database Issues?**
   - Clear cache: `php artisan cache:clear`
   - Fresh start: `php artisan migrate:fresh --seed`

## 🎨 Styling

- Menggunakan **Tailwind CSS** via CDN
- Responsive dan mobile-friendly
- Color scheme: Blue primary, with status indicators

## 🔒 Security

- ✅ CSRF protection
- ✅ Password hashing (bcrypt)
- ✅ Role-based access control
- ✅ Input validation
- ✅ SQL injection prevention

## 📞 Troubleshooting

**Database connection error?**
- Check `.env` file
- Ensure MySQL is running
- Verify credentials

**Login not working?**
- Clear cookies: `Ctrl+Shift+Delete`
- Run `php artisan migrate` 
- Run `php artisan db:seed`

**Migration error?**
```bash
php artisan migrate:refresh
php artisan db:seed
```

## 📝 Next Steps

1. Run database migrations
2. Seed test data
3. Start development server
4. Test all features
5. Customize as needed
6. Deploy to production (when ready)

---

## Project Summary

| Component | Status |
|-----------|--------|
| Database Migrations | ✅ Complete |
| Models & Relations | ✅ Complete |
| Controllers | ✅ Complete |
| Routes & Middleware | ✅ Complete |
| Views (Admin) | ✅ Complete |
| Views (Employee) | ✅ Complete |
| Authentication | ✅ Complete |
| Documentation | ✅ Complete |

**Overall: 100% COMPLETE ✨**

---

Enjoy your attendance system! 🎉

For detailed documentation, see:
- README_PROJECT.md
- API_DOCUMENTATION.md
- SETUP_GUIDE.md
