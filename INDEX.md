# 📚 Website Absensi - Documentation Index

Welcome! Pilih dokumen yang sesuai dengan kebutuhan Anda:

## 🚀 Mulai Di Sini

### Untuk pengguna baru yang ingin langsung mencoba:
**👉 Start with: [QUICKSTART.md](QUICKSTART.md)** (5 menit)
- Setup database
- Jalankan server
- Login dengan test credentials
- Explore fitur

### Untuk pengguna XAMPP:
**👉 Read: [RUNNING_WITH_XAMPP.md](RUNNING_WITH_XAMPP.md)**
- Start XAMPP services
- Setup database
- Troubleshooting tips

---

## 📖 Dokumentasi Lengkap

### 1. **QUICKSTART.md** ⭐ START HERE
   - 5-minute setup guide
   - Test credentials
   - Key routes reference
   - Troubleshooting tips

### 2. **README_PROJECT.md**
   - Project overview
   - Fitur lengkap
   - Database schema
   - Folder structure
   - Security features

### 3. **SETUP_GUIDE.md**
   - Detailed installation
   - Database configuration
   - Environment setup
   - Migration guide

### 4. **API_DOCUMENTATION.md**
   - All routes documented
   - Request/response examples
   - CSRF information
   - Error handling

### 5. **RUNNING_WITH_XAMPP.md**
   - XAMPP integration guide
   - Port configuration
   - Troubleshooting
   - Database verification

### 6. **PROJECT_CHECKLIST.md**
   - Feature completion status
   - Component checklist
   - Production readiness

### 7. **FILE_INVENTORY.md**
   - Complete file listing
   - Directory structure
   - Code statistics

### 8. **MASTER_CHECKLIST.md**
   - Comprehensive checklist
   - Phase-by-phase progress
   - Quality assurance

---

## 🎯 By Use Case

### I want to **start the project**
```
1. QUICKSTART.md (5 min)
2. Run setup.bat or setup.sh
3. Open http://localhost:8000/login
```

### I want to **understand the project structure**
```
1. README_PROJECT.md
2. FILE_INVENTORY.md
3. Explore source code
```

### I want to **deploy to production**
```
1. README_PROJECT.md → Production Deployment section
2. SETUP_GUIDE.md → Full setup
3. Configure .env for production
```

### I want to **modify the code**
```
1. README_PROJECT.md → Project Structure
2. API_DOCUMENTATION.md → Routes reference
3. Read source code files
```

### I want to **troubleshoot issues**
```
1. QUICKSTART.md → Troubleshooting section
2. RUNNING_WITH_XAMPP.md → XAMPP troubleshooting
3. Check storage/logs/laravel.log
```

### I want to **customize the design**
```
1. README_PROJECT.md → Styling section
2. resources/views/admin/layouts/app.blade.php
3. resources/views/karyawan/layouts/app.blade.php
```

### I want to **add new features**
```
1. API_DOCUMENTATION.md → Understand routes
2. app/Http/Controllers/ → Study patterns
3. resources/views/ → Study view patterns
```

---

## 📋 Quick Reference

### Test Credentials
```
Admin:
- Email: admin@example.com
- Password: password

Employee:
- Email: karyawan@example.com
- Password: password
```

### Key URLs
```
Login:      http://localhost:8000/login
Admin:      http://localhost:8000/admin/dashboard
Employee:   http://localhost:8000/karyawan/dashboard
phpMyAdmin: http://localhost/phpmyadmin
```

### Common Commands
```bash
# Start server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Fresh start
php artisan migrate:fresh --seed

# Show routes
php artisan route:list
```

---

## 🎓 Learning Path

### Beginner
1. QUICKSTART.md - Understand what's available
2. Login and explore admin panel
3. Login as employee and test features
4. Read RUNNING_WITH_XAMPP.md if using XAMPP

### Intermediate
1. README_PROJECT.md - Understand structure
2. API_DOCUMENTATION.md - Learn all routes
3. Review source code in `app/` directory
4. FILE_INVENTORY.md - See all files

### Advanced
1. MASTER_CHECKLIST.md - See full development process
2. PROJECT_CHECKLIST.md - Understand requirements
3. Review database schema and migrations
4. Customize and extend functionality

---

## 📞 Quick Help

### The app won't start
→ Check RUNNING_WITH_XAMPP.md → Troubleshooting section

### I can't login
→ Run `php artisan db:seed` to create test data

### Database connection error
→ Check `.env` file and MySQL connection

### Port 8000 already in use
→ Use `php artisan serve --port=8001`

### Want to reset everything
→ Run `php artisan migrate:fresh --seed`

---

## 📂 Documentation Organization

```
Documentation/
├── 🚀 QUICKSTART.md ........................... START HERE!
├── 📖 README_PROJECT.md ....................... Complete guide
├── 🔧 SETUP_GUIDE.md ......................... Detailed setup
├── 🌐 API_DOCUMENTATION.md ................... Routes & API
├── 🖥️  RUNNING_WITH_XAMPP.md ................. XAMPP guide
├── ✅ PROJECT_CHECKLIST.md ................... Features done
├── 📋 FILE_INVENTORY.md ...................... File listing
├── 🎯 MASTER_CHECKLIST.md .................... Full process
├── 📚 THIS FILE (INDEX.md) ................... You are here!
├── setup.bat ................................ Windows setup
└── setup.sh .................................. Linux/Mac setup
```

---

## 🌟 Features at a Glance

### Admin Can:
- ✅ View dashboard with statistics
- ✅ Manage jabatan (positions)
- ✅ Manage karyawan (employees)
- ✅ Monitor employee attendance
- ✅ Create employee accounts

### Employee Can:
- ✅ Clock in (absen hadir)
- ✅ Clock out (absen pulang)
- ✅ Submit leave request (izin)
- ✅ Submit sick leave (sakit)
- ✅ View profile
- ✅ See attendance status

### System:
- ✅ Role-based access control
- ✅ Secure authentication
- ✅ Data validation
- ✅ Error handling
- ✅ Responsive UI

---

## 💾 Database Tables

| Table | Rows | Purpose |
|-------|------|---------|
| users | 3 | Stores user accounts (admin & employees) |
| jabatans | 3 | Stores job positions |
| absensis | 2+ | Stores attendance records |

Total: **3 tables** with proper relationships and constraints

---

## 📊 Project Statistics

- **Models:** 3
- **Controllers:** 6  
- **Views:** 15+
- **Routes:** 20+
- **Migrations:** 3
- **Test Users:** 3
- **Documentation Files:** 8
- **Total Files:** 40+

---

## ✨ What's Included

✅ Complete source code
✅ Database migrations & seeders
✅ 8 comprehensive documentation files
✅ Automated setup scripts
✅ Test data included
✅ Security features implemented
✅ Responsive UI design
✅ Production-ready architecture

---

## 🎯 Next Steps

1. **First Time?**
   → Open QUICKSTART.md

2. **Need Setup Help?**
   → Open RUNNING_WITH_XAMPP.md or SETUP_GUIDE.md

3. **Want Full Details?**
   → Open README_PROJECT.md

4. **Need API Reference?**
   → Open API_DOCUMENTATION.md

5. **Ready to Code?**
   → Check source files in `app/` directory

---

## 📞 Support

For any issues or questions:

1. Check the **Troubleshooting** section in relevant docs
2. Review the **API_DOCUMENTATION.md**
3. Check **storage/logs/laravel.log** for errors
4. Run `php artisan migrate:fresh --seed` for fresh start

---

## 🎉 You're All Set!

Everything is ready to go. Choose your starting point above and let's get started!

**Happy coding! 🚀**

---

*Documentation Version: 1.0*
*Last Updated: November 29, 2025*
*Laravel 12 • MySQL • Tailwind CSS*
