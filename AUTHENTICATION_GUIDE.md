# Panduan Sistem Autentikasi Parkir67

## Ringkasan
Sistem autentikasi Parkir67 mengharuskan semua pengguna login terlebih dahulu sebelum mengakses aplikasi. Pengguna dibagi menjadi dua kategori:

1. **Admin (Admin, Petugas, Owner)**: Dapat mengakses dashboard admin
2. **Pengguna Biasa**: Hanya dapat mengakses halaman publik (home, fitur, lokasi, kontak, parkir)

## Konfigurasi Email Admin

Edit file `.env`:

```env
# Admin domains (comma-separated) - emails dengan domain ini menjadi admin
SPECIAL_ADMIN_DOMAINS=admin@example.com,petugas@example.com,owner@example.com
```

Silahkan ubah email sesuai kebutuhan Anda. Semua email dalam daftar ini akan otomatis menjadi admin.

## Test Login Credentials

Jalankan seeder untuk membuat user test:

```bash
php artisan db:seed
```

### Pengguna Admin:
- Email: `admin@example.com` | Password: `password`
- Email: `petugas@example.com` | Password: `password`
- Email: `owner@example.com` | Password: `password`

### Pengguna Biasa:
- Email: `user@example.com` | Password: `password`

## Alur Login

```
User akses aplikasi
        ↓
  ┌─────────────────────┐
  │ Halaman Publik?     │
  │ (Home,Fitur,       │
  │  Lokasi,Kontak)    │
  └─────────────────────┘
        ↙       ↘
      Ya        Tidak
       ↓          ↓
    Akses     [Perlu Login]
   Langsung     ↓
            Input email & password
                  ↓
         Cek SPECIAL_ADMIN_DOMAINS
            ↙          ↘
         Admin?       Biasa?
           ↓            ↓
     /admin/dashboard  /parkir
     (Dashboard Admin) (Fitur Parkir)
```

## File Perubahan

### 1. **AuthController.php**
Logika login:
- Validasi email & password
- Cek apakah email ada di `SPECIAL_ADMIN_DOMAINS`
- Update kolom `is_admin` berdasarkan email
- Redirect ke dashboard admin atau home

### 2. **IsAdmin Middleware**
Melindungi routes admin dengan:
- Cek user sudah login
- Cek user adalah admin (`is_admin = true`)
- Return 403 jika bukan admin

### 3. **routes/web.php**
Tiga grup routes:
1. **Public login** - Tidak perlu auth
2. **User routes** - Perlu auth
3. **Admin routes** - Perlu auth + isAdmin

### 4. **.env**
Daftar email domain admin yang diizinkan

### 5. **DatabaseSeeder.php**
Membuat user test otomatis dari `SPECIAL_ADMIN_DOMAINS`

## Routes yang Tersedia

### Public Routes (Tidak perlu login)
```
GET  /                 - Home
GET  /fitur            - Fitur
GET  /lokasi           - Lokasi
GET  /kontak           - Kontak
GET  /login            - Tampilkan form login
POST /login            - Proses login
```

### User Routes (Memerlukan Auth)
```
GET  /parkir           - Halaman Parkir
POST /parkir/mulai     - Mulai parkir
POST /parkir/selesai   - Selesai parkir
GET  /parkir/receipt/{parkir}     - Cetak kwitansi
POST /logout           - Logout
```

### Admin Routes (Memerlukan Auth + IsAdmin)
```
GET  /admin/dashboard           - Dashboard Admin
GET  /admin/users               - List Pengguna
GET  /admin/parkirs             - List Parkir
GET  /admin/slots               - Manajemen Slot
GET  /admin/audit-logs          - Log Audit
GET  /admin/reports             - Report
```

## Middleware Protection

```php
// Public pages - no middleware needed
Route::get('/', ...);
Route::get('/fitur', ...);
Route::get('/lokasi', ...);
Route::get('/kontak', ...);

// Routes yang butuh login
Route::middleware([Authenticate::class])->group(function () {
    Route::get('/parkir', ...);
    Route::post('/parkir/mulai', ...);
    Route::post('/parkir/selesai', ...);
});

// Routes khusus admin saja
Route::middleware([Authenticate::class, IsAdmin::class])->group(function () {
    Route::get('/admin/dashboard', ...);
    // ... admin routes lainnya
});
```

## Database Schema

Kolom user yang relvan:
- `id` - Primary key
- `email` - Email unik
- `password` - Password hash
- `is_admin` - Boolean flag untuk admin
- `name` - Nama pengguna
- `created_at` / `updated_at` - Timestamps

## Logika Email Domain

Contoh implementasi:

```php
// Dari .env: SPECIAL_ADMIN_DOMAINS=admin@example.com,petugas@example.com,owner@example.com

$email = 'petugas@example.com';
$adminEmails = ['admin@example.com', 'petugas@example.com', 'owner@example.com'];

if (in_array($email, $adminEmails)) {
    // Email ada dalam daftar admin
    $user->is_admin = true;
} else {
    // Email adalah user biasa
    $user->is_admin = false;
}
```

## Testing

Buka aplikasi dan coba login:

1. Login dengan email admin → Redirect ke `/admin/dashboard`
2. Login dengan email biasa → Redirect ke `/`
3. Logout → Redirect ke `/` dan perlu login lagi untuk akses routes

## Modifikasi Email Admin

Untuk menambah/mengurangi email admin:

1. Edit `.env`:
```env
SPECIAL_ADMIN_DOMAINS=admin@example.com,petugas@example.com,owner@example.com,manager@example.com
```

2. Jalankan seeder (opsional):
```bash
php artisan db:seed
```

User lama akan diupdate, user baru akan dibuat otomatis saat login.

## Catatan Penting

- Password default di seeder adalah `password` - ubah di production
- Jangan commit `.env` ke git (gunakan `.env.example`)
- `is_admin` di-update otomatis setiap login berdasarkan email
- Hapus user dari `.env` tidak otomatis menghapus dari database, cukup set `is_admin = false`

## Troubleshooting

### User tidak bisa login
- Pastikan email ada di database (jalankan `php artisan db:seed`)
- Pastikan password benar
- Clear cache: `php artisan cache:clear`

### Admin tidak bisa akses dashboard
- Pastikan email ada di `SPECIAL_ADMIN_DOMAINS` di `.env`
- Jalankan `php artisan db:seed` ulang
- Logout dan login kembali

### Routes 404 setelah edit
- Jalankan `php artisan route:cache` jika cache diaktifkan
- Atau `php artisan config:cache`
