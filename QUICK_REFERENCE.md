# Quick Reference - Sistem Autentikasi Parkir67

## 🚀 Quick Start

```bash
# 1. Setup .env (sudah ada SPECIAL_ADMIN_DOMAINS)
cp .env.example .env

# 2. Generate test data
php artisan db:seed

# 3. Login di browser
# http://localhost:8000/login
```

## 👤 Test Credentials

```
Admin:
  Email: admin@example.com
  Pass:  password
  → Redirect ke /admin/dashboard

Petugas:
  Email: petugas@example.com
  Pass:  password
  → Redirect ke /admin/dashboard

Owner:
  Email: owner@example.com
  Pass:  password
  → Redirect ke /admin/dashboard

User Biasa:
  Email: user@example.com
  Pass:  password
  → Redirect ke /parkir
```

## 🔗 Route Structure

```
PUBLIC (tidak perlu login):
├─ GET  /                    → Home
├─ GET  /fitur               → Features
├─ GET  /lokasi              → Location
├─ GET  /kontak              → Contact
├─ GET  /login               → Login Form
└─ POST /login               → Process Login

AUTHENTICATED (perlu login):
├─ GET  /parkir              → Parking Page
├─ POST /parkir/mulai        → Start Parking
├─ POST /parkir/selesai      → End Parking
├─ GET  /parkir/receipt/:id  → Receipt
├─ GET  /parkir/receipt/:id/pdf
└─ POST /logout              → Logout

ADMIN ONLY (perlu login + admin role):
├─ GET  /admin/dashboard
├─ GET  /admin/users
├─ GET  /admin/parkirs
├─ GET  /admin/slots
├─ GET  /admin/audit-logs
├─ GET  /admin/reports
└─ ... (more admin routes)
```

## 🔐 Authentication Flow

```javascript
1. User akses aplikasi
   ↓
2. Halaman publik? YA → Akses langsung
              TIDAK → Redirect ke /login
   ↓
3. Input email & password
   ↓
4. Validasi di database
   ↓
5. Cek email di SPECIAL_ADMIN_DOMAINS
   ↓
6. Admin? YA → /admin/dashboard
        TIDAK → /parkir
         atau
          (untuk logout) → /
```

## ⚙️ .env Configuration

```ini
# Email domain yang menjadi admin
SPECIAL_ADMIN_DOMAINS=admin@example.com,petugas@example.com,owner@example.com

# Contoh untuk menambah:
SPECIAL_ADMIN_DOMAINS=admin@example.com,petugas@example.com,owner@example.com,manager@example.com

# Contoh untuk custom domain:
SPECIAL_ADMIN_DOMAINS=admin@perusahaan.com,petugas@perusahaan.com,owner@perusahaan.com
```

## 🔍 Bagaimana Email Domain Bekerja

```php
// .env
SPECIAL_ADMIN_DOMAINS=admin@example.com,petugas@example.com,owner@example.com

// AuthController
$email = "admin@example.com";
$adminEmails = ["admin@example.com", "petugas@example.com", "owner@example.com"];

if (in_array($email, $adminEmails)) {
    // Set is_admin = true di database
    $user->is_admin = true;  ✅
}

// vs

$email = "user@example.com";
if (in_array($email, $adminEmails)) {
    // FALSE - email tidak ada di daftar
    $user->is_admin = false;  ✅
}
```

## 🧪 Testing Flow

### Test 1: Public Pages
```shell
# Harus work tanpa login
curl http://localhost:8000/
curl http://localhost:8000/fitur
curl http://localhost:8000/lokasi
curl http://localhost:8000/kontak
```

### Test 2: Login Admin
```
1. GET  http://localhost:8000/login
2. POST /login (admin@example.com, password)
3. Expected: Redirect to /admin/dashboard ✅
```

### Test 3: Login User
```
1. GET  http://localhost:8000/login
2. POST /login (user@example.com, password)
3. Expected: Redirect to /parkir ✅
```

### Test 4: Protected Routes
```
1. Not logged in?
2. GET http://localhost:8000/parkir
3. Expected: Redirect to /login ✅
```

### Test 5: Admin Only Routes
```
1. Login as user@example.com
2. GET http://localhost:8000/admin/dashboard
3. Expected: 403 Forbidden ✅
```

## 📁 Modified Files

```
.env                                    ← Added SPECIAL_ADMIN_DOMAINS
.env.example                            ← Added SPECIAL_ADMIN_DOMAINS
app/Http/Controllers/AuthController.php ← Updated loginProcess()
routes/web.php                          ← Restructured with auth middleware
database/seeders/DatabaseSeeder.php     ← Updated to use SPECIAL_ADMIN_DOMAINS
```

## 🎯 Key Functions

### In AuthController
```php
// Check admin email
$adminEmails = array_map('trim', explode(',', env('SPECIAL_ADMIN_DOMAINS', '')));
$shouldBeAdmin = in_array($data['email'], $adminEmails);

// Update user
$user->update(['is_admin' => $shouldBeAdmin]);

// Redirect
if ($user->is_admin) {
    return redirect()->intended(route('admin.dashboard'));
}
return redirect()->intended(route('home'));
```

### In Middleware IsAdmin
```php
public function handle(Request $request, Closure $next)
{
    $user = Auth::user();
    if (!$user || !$user->is_admin) {
        abort(403, 'Unauthorized.');
    }
    return $next($request);
}
```

## 🐛 Common Issues & Fix

| Issue | Solution |
|-------|----------|
| Login gagal | Jalankan `php artisan db:seed` |
| Admin tidak akses dashboard | Cek email di SPECIAL_ADMIN_DOMAINS di .env |
| Redirect loop | Clear cache: `php artisan cache:clear` |
| Routes 404 | Jalankan `php artisan route:cache --clear` |
| Test gagal | Update tests untuk pakai `actingAs($user)` |

## 💾 Database

```sql
-- User table structure (sudah ada)
CREATE TABLE users (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    is_admin BOOLEAN DEFAULT FALSE,  ← Kolom ini sudah ada
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## 🔗 Useful Commands

```bash
# Test auth system
php artisan test

# List all routes
php artisan route:list

# Tinker console
php artisan tinker
> \App\Models\User::all();
> Auth::user();

# Clear cache
php artisan cache:clear
php artisan config:cache --clear

# Seed database
php artisan db:seed

# Fresh migrate
php artisan migrate:fresh --seed
```

## 📖 Documentation

- [AUTHENTICATION_GUIDE.md](./AUTHENTICATION_GUIDE.md) - Dokumentasi lengkap
- [IMPLEMENTATION_SUMMARY.md](./IMPLEMENTATION_SUMMARY.md) - Ringkasan implementasi
- [.env.example](./.env.example) - Template environment

## ✅ Checklist

- [x] Login required untuk parkir & admin
- [x] Auto admin assignment berdasarkan email
- [x] Database seeder with admin emails
- [x] Route protection dengan middleware
- [x] Redirect berdasarkan role
- [x] IsAdmin middleware protection
- [x] Public pages accessible without login
- [x] Documentation & quick reference

---
**Version:** 1.0  
**Updated:** 27 Feb 2026  
**Author:** Parkir67 Development Team
