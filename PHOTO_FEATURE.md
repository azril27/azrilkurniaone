# Fitur Foto Profil Karyawan

## 📸 Ringkasan Fitur
Implementasi lengkap sistem upload dan display foto profil untuk setiap karyawan dengan preview real-time dan fallback avatar.

## 🎯 Lokasi Implementasi

### 1. **Backend - Controller** (`app/Http/Controllers/Admin/KaryawanController.php`)

#### Upload Logic di `store()` method:
```php
'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

if ($request->hasFile('foto_profil')) {
    $file = $request->file('foto_profil');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('uploads/profile'), $filename);
    $validated['foto_profil'] = 'uploads/profile/' . $filename;
}
```

#### Update Logic di `update()` method:
```php
// Delete old file jika ada
if ($karyawan->foto_profil && file_exists(public_path($karyawan->foto_profil))) {
    unlink(public_path($karyawan->foto_profil));
}

// Upload file baru
if ($request->hasFile('foto_profil')) {
    $file = $request->file('foto_profil');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('uploads/profile'), $filename);
    $validated['foto_profil'] = 'uploads/profile/' . $filename;
}
```

### 2. **Database**
- Field: `users.foto_profil` (nullable string)
- Format: `uploads/profile/TIMESTAMP_filename.ext`
- Contoh: `uploads/profile/1704067200_photo.jpg`

### 3. **Views - Upload Form** 

#### `resources/views/admin/karyawan/create.blade.php`
- Grid layout: Photo section (left) + Form fields (right)
- Circular photo preview (w-40 h-40)
- Hidden file input dengan click-to-upload
- JavaScript preview: `previewImage()` function
- File validation: image only, max 2MB
- Fallback: Blue gradient circle dengan SVG icon

#### `resources/views/admin/karyawan/edit.blade.php`
- Sama seperti create
- Shows existing photo jika ada
- Delete old photo automatic sebelum upload baru

### 4. **Views - Display Photo**

#### `resources/views/admin/karyawan/index.blade.php`
- Circular thumbnail (w-12 h-12) di column Foto
- Fallback: Blue gradient circle dengan inisial nama
- Display logic:
```blade
@if($karyawan->foto_profil && file_exists(public_path($karyawan->foto_profil)))
    <img src="{{ asset($karyawan->foto_profil) }}" class="w-12 h-12 rounded-full object-cover shadow-md">
@else
    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-300 to-blue-500 flex items-center justify-center text-white font-bold">
        {{ substr($karyawan->nama, 0, 1) }}
    </div>
@endif
```

#### `resources/views/admin/dashboard.blade.php`
- Tambahan column Foto di attendance table
- Same display logic seperti index
- Thumbnail (w-12 h-12) di sebelah nama

#### `resources/views/karyawan/profile.blade.php`
- Large photo display (w-40 h-40)
- Rounded full circle dengan shadow
- Border-4 dengan blue accent
- Fallback: Blue gradient dengan inisial (text-6xl)

#### `resources/views/karyawan/dashboard.blade.php`
- Small photo (w-24 h-24) di header
- Display di sebelah greeting message
- Link ke profile untuk lihat detail
- Rounded full circle dengan shadow

## 📁 File Structure
```
public/
├── uploads/
│   └── profile/
│       ├── 1704067200_photo1.jpg
│       ├── 1704067300_photo2.png
│       └── ...
```

## 🔧 Teknologi Stack

### Validation
- Image type check: jpeg, png, jpg, gif
- Max size: 2MB
- Nullable (optional)

### File Storage
- Location: `public/uploads/profile/`
- Naming: `TIMESTAMP_ORIGINALNAME.EXT`
- Public accessible (via asset helper)

### Frontend
- Tailwind CSS: Styling & layout
- JavaScript: Client-side preview
- HTML5: File input dengan accept attribute

### Database
- Field type: nullable string
- Default: NULL

## 🚀 Cara Menggunakan

### Upload Foto Saat Create:
1. Go to `/admin/karyawan/create`
2. Click pada area preview foto (biru gradient circle)
3. Pilih file dari komputer
4. Preview akan tampil otomatis
5. Submit form

### Update Foto Saat Edit:
1. Go to `/admin/karyawan/{id}/edit`
2. Click area foto untuk ganti
3. Foto lama otomatis dihapus
4. Foto baru diupload
5. Submit form

### Lihat Foto:
- Admin karyawan list: `/admin/karyawan`
- Admin dashboard: `/admin/dashboard` (attendance table)
- Employee profile: `/karyawan/profile`
- Employee dashboard: `/karyawan/dashboard`

## 📋 Checklist Implementasi

✅ Backend file upload handling (store method)
✅ Backend file update + delete old file (update method)
✅ Create form dengan photo upload UI
✅ Edit form dengan photo upload UI
✅ JavaScript preview functionality
✅ File validation (type, size)
✅ Photo display di admin karyawan list (index)
✅ Photo display di admin dashboard (attendance table)
✅ Photo display di employee profile
✅ Photo display di employee dashboard
✅ Fallback avatar (gradient circle dengan inisial)
✅ Public directory creation (`public/uploads/profile/`)

## 🎨 UI/UX Details

### Color Scheme
- Upload area: Blue gradient (from-blue-50 to-blue-100)
- Fallback avatar: Blue gradient (from-blue-300 to-blue-500)
- Borders: Blue accent

### Sizing
- List thumbnails: 12x12 (w-12 h-12)
- Profile preview: 40x40 (w-40 h-40)
- Dashboard header: 24x24 (w-24 h-24)

### Effects
- Shadow: shadow-md, shadow-lg
- Hover: scale-110 on preview
- Transitions: duration-200, duration-300
- Border radius: rounded-full

## 🐛 Troubleshooting

### Foto tidak muncul
1. Check apakah `public/uploads/profile/` directory sudah ada
2. Check file permissions: `public/uploads/profile/` harus writable
3. Check file exists dengan `file_exists(public_path($foto))`
4. Verify path format: `uploads/profile/TIMESTAMP_filename.ext`

### Upload gagal
1. Check file size: max 2MB
2. Check file type: hanya jpeg, png, jpg, gif
3. Check form enctype: `enctype="multipart/form-data"`
4. Check disk space

### Preview tidak muncul di form
1. Check JavaScript function `previewImage()` tersedia
2. Check file input ID: `#foto_profil`
3. Check browser console untuk errors

## 📝 Notes
- Foto disimpan di public folder, accessible langsung via asset()
- Old foto otomatis dihapus saat update
- Fallback avatar menggunakan inisial nama (first character)
- All views sudah update untuk display foto dengan fallback
- Directory auto-create via file->move() method
