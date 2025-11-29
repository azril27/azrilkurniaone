# Menjalankan Project dengan XAMPP

## Prerequisites

- XAMPP sudah terinstall (dengan Apache, MySQL, PHP 8.2+)
- Composer sudah terinstall
- Project sudah di folder `C:\xampp\htdocs\azrilabsen`

## Setup Steps

### 1. Start XAMPP Services

**Windows:**
1. Buka XAMPP Control Panel
2. Click "Start" untuk Apache
3. Click "Start" untuk MySQL
4. Pastikan kedua service berjalan (highlight hijau)

Atau jalankan command:
```bash
cd C:\xampp\
apache_start.bat
mysql_start.bat
```

### 2. Verify MySQL

Buka command prompt dan cek MySQL:
```bash
mysql -u root -p
# Jika minta password, tekan Enter (default: kosong)
# Ketik: exit
```

### 3. Setup Database

```bash
cd C:\xampp\htdocs\azrilabsen

# Install composer dependencies
composer install

# Create .env file jika belum ada
copy .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed test data
php artisan db:seed
```

Atau gunakan script otomatis:
```bash
setup.bat
```

### 4. Jalankan Development Server

```bash
cd C:\xampp\htdocs\azrilabsen
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### 5. Access Application

Buka browser dan akses:
```
http://localhost:8000/login
```

Login dengan:
- Email: `admin@example.com`
- Password: `password`

## Konfigurasi Database

File `.env` sudah dikonfigurasi untuk MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Database name otomatis dibuat saat migration.

## Troubleshooting dengan XAMPP

### Apache tidak berjalan?
1. Check port 80 tidak terpakai
2. Cek error log di `C:\xampp\apache\logs\error.log`
3. Restart XAMPP

### MySQL tidak berjalan?
1. Check port 3306 tidak terpakai
2. Cek error log di `C:\xampp\mysql\data\`
3. Restart XAMPP

### Localhost refused to connect?
1. Pastikan Apache running
2. Pastikan URL benar: `http://localhost:8000` (bukan :80)
3. Check firewall settings

### Database connection error?
1. Pastikan MySQL sudah running
2. Check `.env` credentials
3. Run: `php artisan migrate` again

### 500 Internal Server Error?
1. Check logs: `storage/logs/laravel.log`
2. Run: `php artisan cache:clear`
3. Run: `php artisan config:clear`

## Testing Features

### Test Admin Features
1. Login dengan admin@example.com
2. Ke `/admin/dashboard` - Lihat statistik
3. Ke `/admin/jabatan` - Buat/edit/hapus jabatan
4. Ke `/admin/karyawan` - Buat/edit/hapus karyawan

### Test Employee Features
1. Logout (jika masih login admin)
2. Login dengan karyawan@example.com
3. Ke `/karyawan/dashboard` - Absen hadir/pulang
4. Submit izin atau sakit
5. Lihat profile

### Verify Database

Buka phpMyAdmin di `http://localhost/phpmyadmin`:
1. Login dengan username: root, password: kosong
2. Select database: laravel
3. Check tables: users, jabatans, absensis

## Common Ports

| Service | Port | URL |
|---------|------|-----|
| Apache | 80 | http://localhost |
| MySQL | 3306 | mysql://root@localhost |
| Laravel Dev Server | 8000 | http://localhost:8000 |
| phpMyAdmin | 80 | http://localhost/phpmyadmin |

## File Locations

```
C:\xampp\
├── htdocs\
│   └── azrilabsen\  <- Project folder
├── apache\
│   ├── logs\
│   │   └── error.log
│   └── conf\
│       └── httpd.conf
├── mysql\
│   ├── data\  <- Database files
│   └── bin\
│       └── mysql.exe
└── php\
    └── php.ini
```

## Useful Commands

```bash
# Navigate to project
cd C:\xampp\htdocs\azrilabsen

# Run Laravel development server
php artisan serve

# Show all routes
php artisan route:list

# Check database migrations status
php artisan migrate:status

# Rollback last migration
php artisan migrate:rollback

# Fresh migration (danger: delete all data)
php artisan migrate:fresh --seed

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Tinker shell (PHP REPL)
php artisan tinker

# Generate new controller
php artisan make:controller ControllerName

# Generate new model
php artisan make:model ModelName

# Generate new migration
php artisan make:migration create_table_name
```

## Stopping Services

### Stop Gracefully
1. Close terminal running `php artisan serve`
2. In XAMPP Control Panel, click "Stop" for Apache and MySQL

### Or Use Command
```bash
# Stop PHP built-in server
Ctrl + C

# Stop XAMPP services
cd C:\xampp\
apache_stop.bat
mysql_stop.bat
```

## Development Tips

1. **Hot Reload**: Edit files langsung, browser refresh otomatis
2. **Debug Mode**: Set `APP_DEBUG=true` di `.env`
3. **Log Files**: Check `storage/logs/laravel.log` untuk errors
4. **Database Viewer**: Buka phpMyAdmin untuk inspect database
5. **Artisan Commands**: Gunakan untuk generate code dan maintenance

## Production Checklist

Sebelum production (tidak untuk XAMPP):

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate SSL certificate
- [ ] Setup proper .env variables
- [ ] Run `php artisan optimize`
- [ ] Setup cron jobs (jika ada)
- [ ] Configure web server (Apache/Nginx)
- [ ] Setup database backups
- [ ] Monitor logs dan performance

## Next Steps

1. ✅ Start XAMPP
2. ✅ Run migrations
3. ✅ Seed test data
4. ✅ Start Laravel server
5. ✅ Login dan test
6. 📝 Read documentation
7. 🎨 Customize as needed
8. 🚀 Deploy when ready

---

Happy coding! 🎉

Questions? Check:
- QUICKSTART.md
- README_PROJECT.md
- API_DOCUMENTATION.md
