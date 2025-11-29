# Website Absensi API Documentation

## Base URL
```
http://localhost:8000
```

## Authentication Endpoints

### Login
```
POST /login
Content-Type: application/x-www-form-urlencoded

Parameters:
- email (required)
- password (required)
- remember (optional) - checkbox value

Response:
- Redirect to dashboard based on role (admin or karyawan)
- Or redirect to login with error messages
```

**Example:**
```bash
curl -X POST http://localhost:8000/login \
  -d "email=admin@example.com" \
  -d "password=password" \
  --cookie-jar cookies.txt
```

### Logout
```
POST /logout
Headers:
- X-CSRF-TOKEN: {csrf_token}

Response:
- Redirect to home page
- Session invalidated
```

## Admin Routes

### Dashboard
```
GET /admin/dashboard

Response:
- Statistics (hadir, izin, sakit, pulang)
- Table of all employees with today's attendance status
```

### Jabatan Management

#### List Jabatan
```
GET /admin/jabatan?page=1

Response:
- Paginated list of jabatan
- 10 items per page
```

#### Create Jabatan (Form)
```
GET /admin/jabatan/create

Response:
- Form HTML for creating new jabatan
```

#### Store Jabatan
```
POST /admin/jabatan
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Parameters:
- nama_jabatan (required, max 255)

Response:
- Redirect to /admin/jabatan with success message
- Or back to form with validation errors
```

#### Edit Jabatan (Form)
```
GET /admin/jabatan/{jabatan_id}/edit

Response:
- Form HTML pre-filled with jabatan data
```

#### Update Jabatan
```
PUT /admin/jabatan/{jabatan_id}
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Parameters:
- _method: PUT
- nama_jabatan (required, max 255)

Response:
- Redirect to /admin/jabatan with success message
```

#### Delete Jabatan
```
DELETE /admin/jabatan/{jabatan_id}
Headers:
- X-CSRF-TOKEN: {csrf_token}

Response:
- Redirect to /admin/jabatan with success message
```

### Karyawan Management

#### List Karyawan
```
GET /admin/karyawan?page=1

Response:
- Paginated list of employees
- 10 items per page
- Including: nama, email, nomor_telepon, jabatan
```

#### Create Karyawan (Form)
```
GET /admin/karyawan/create

Response:
- Form HTML with:
  - Input fields: nama, email, nomor_telepon, password, password_confirmation
  - Select dropdown for jabatan
```

#### Store Karyawan
```
POST /admin/karyawan
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Parameters:
- nama (required, max 255)
- email (required, unique, email format)
- nomor_telepon (required, max 15)
- jabatan_id (required, exists in jabatans table)
- password (required, min 6)
- password_confirmation (required, must match password)

Response:
- Redirect to /admin/karyawan with success message
- Or back to form with validation errors
- Auto-creates login account with role 'karyawan'
- Password is hashed using bcrypt
```

#### Edit Karyawan (Form)
```
GET /admin/karyawan/{user_id}/edit

Response:
- Form HTML pre-filled with employee data
- Password field is optional (leave blank to keep current password)
```

#### Update Karyawan
```
PUT /admin/karyawan/{user_id}
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Parameters:
- _method: PUT
- nama (required, max 255)
- email (required, unique except current user, email format)
- nomor_telepon (required, max 15)
- jabatan_id (required, exists in jabatans table)
- password (optional, min 6 if provided)
- password_confirmation (optional, must match password if provided)

Response:
- Redirect to /admin/karyawan with success message
```

#### Delete Karyawan
```
DELETE /admin/karyawan/{user_id}
Headers:
- X-CSRF-TOKEN: {csrf_token}

Response:
- Redirect to /admin/karyawan with success message
```

## Employee Routes

### Dashboard
```
GET /karyawan/dashboard

Response:
- Employee interface with:
  - Button: Absen Hadir (if not already clocked in)
  - Button: Absen Pulang (only if already clocked in)
  - Form: Lapor Izin (if not already reported)
  - Form: Lapor Sakit (if not already reported)
```

### Profile
```
GET /karyawan/profile

Response:
- Profile information:
  - nama, email, nomor_telepon, jabatan
  - foto_profil (if available)
```

### Attendance Actions

#### Clock In (Absen Hadir)
```
POST /karyawan/absen-hadir
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Response:
- Redirect to dashboard with success message
- Or error if already clocked in today
- Records: jam_masuk with current time, status='hadir'
```

#### Clock Out (Absen Pulang)
```
POST /karyawan/absen-pulang
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Response:
- Redirect to dashboard with success message
- Or error if:
  - Not clocked in yet
  - Already clocked out today
- Records: jam_pulang with current time, status='pulang'
```

#### Submit Leave (Izin)
```
POST /karyawan/izin
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Parameters:
- alasan_izin (required, text)

Response:
- Redirect to dashboard with success message
- Or error if already submitted izin today
- Records: status='izin', keterangan={alasan_izin}
```

#### Submit Sick Leave (Sakit)
```
POST /karyawan/sakit
Content-Type: application/x-www-form-urlencoded
Headers:
- X-CSRF-TOKEN: {csrf_token}

Parameters:
- alasan_sakit (required, text)

Response:
- Redirect to dashboard with success message
- Or error if already submitted sakit today
- Records: status='sakit', keterangan={alasan_sakit}
```

## Error Handling

### Common HTTP Status Codes
- `200 OK` - Success
- `302 Found` - Redirect
- `403 Forbidden` - Unauthorized access (role mismatch)
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation error

### Validation Errors
Response akan mengarahkan kembali ke form dengan:
- Error messages di session flash
- Old input values di form fields
- Highlighted error fields

## CSRF Protection

Semua POST, PUT, DELETE requests memerlukan CSRF token:

```html
<form method="POST" action="/admin/jabatan">
  @csrf
  <!-- form fields -->
</form>
```

Token juga bisa didapatkan dari:
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

Atau di header:
```javascript
headers: {
  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
}
```

## Database Constraints

### Unique Constraints
- `users.email` - Email must be unique
- `absensis(user_id, tanggal, status)` - Only one record per user per date per status

### Foreign Keys
- `users.jabatan_id` -> `jabatans.id` (ON DELETE SET NULL)
- `absensis.user_id` -> `users.id` (ON DELETE CASCADE)

## Rate Limiting

Tidak ada rate limiting yang dikonfigurasi. Untuk production, tambahkan:

```php
Route::middleware(['throttle:60,1'])->group(function () {
  // routes
});
```

## CORS

CORS tidak dienkapsulasi. Untuk API publik, configure di `config/cors.php`.

## Response Format

### Success Response
```json
{
  "message": "Success message",
  "data": {}
}
```

### Error Response
```json
{
  "message": "Error message",
  "errors": {}
}
```

Note: Current implementation menggunakan redirect dan session flash messages, bukan JSON responses.
