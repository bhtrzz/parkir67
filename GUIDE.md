# Panduan Lengkap Membuat Project Parkir 67

## Prerequisites
- PHP 8.2 atau lebih baru
- Composer
- Node.js & NPM
- MySQL atau SQLite
- Git

## Langkah 1: Install Laravel
```bash
composer create-project laravel/laravel parkir67
cd parkir67
```

## Langkah 2: Setup Environment
```bash
# Copy .env
cp .env.example .env

# Generate app key
php artisan key:generate

# Setup database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=parkir67
DB_USERNAME=root
DB_PASSWORD=
```

## Langkah 3: Buat Model dan Migration

### User Model (sudah ada di Laravel)
```bash
php artisan make:migration add_is_admin_to_users_table --table=users
```

Edit migration `add_is_admin_to_users_table.php`:
```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_admin')->default(false);
    });
}
```

### Parkir Model
```bash
php artisan make:model Parkir -m
```

Edit migration `create_parkirs_table.php`:
```php
public function up(): void
{
    Schema::create('parkirs', function (Blueprint $table) {
        $table->id();
        $table->string('jenis_kendaraan'); // motor/mobil
        $table->string('plat_nomor');
        $table->integer('tarif'); // per jam
        $table->timestamp('waktu_mulai');
        $table->timestamp('waktu_selesai')->nullable();
        $table->integer('total_biaya')->nullable();
        $table->string('status')->default('parkir'); // parkir/selesai
        $table->foreignId('slot_id')->nullable()->constrained('slots');
        $table->foreignId('user_id')->nullable()->constrained('users');
        $table->timestamps();
    });
}
```

### Slot Model
```bash
php artisan make:model Slot -m
```

Edit migration `create_slots_table.php`:
```php
public function up(): void
{
    Schema::create('slots', function (Blueprint $table) {
        $table->id();
        $table->string('slot_number')->unique();
        $table->string('type')->nullable(); // motor/mobil
        $table->string('status')->default('available'); // available/occupied/disabled
        $table->timestamps();
    });
}
```

### AuditLog Model
```bash
php artisan make:model AuditLog -m
```

Edit migration `create_audit_logs_table.php`:
```php
public function up(): void
{
    Schema::create('audit_logs', function (Blueprint $table) {
        $table->id();
        $table->string('action');
        $table->foreignId('parkir_id')->nullable()->constrained('parkirs');
        $table->foreignId('user_id')->nullable()->constrained('users');
        $table->json('meta')->nullable();
        $table->timestamps();
    });
}
```

## Langkah 4: Update Model

### User.php
```php
protected $fillable = [
    'name',
    'email',
    'password',
    'is_admin',
];

protected $casts = [
    'is_admin' => 'boolean',
];

public function parkirs()
{
    return $this->hasMany(Parkir::class);
}
```

### Parkir.php
```php
protected $fillable = [
    'jenis_kendaraan',
    'plat_nomor',
    'tarif',
    'waktu_mulai',
    'waktu_selesai',
    'total_biaya',
    'status',
    'slot_id',
    'user_id',
];

protected $casts = [
    'waktu_mulai' => 'datetime',
    'waktu_selesai' => 'datetime',
];

public function slot()
{
    return $this->belongsTo(Slot::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}
```

### Slot.php
```php
protected $fillable = [
    'slot_number',
    'type',
    'status',
];

public function parkirs()
{
    return $this->hasMany(Parkir::class);
}
```

### AuditLog.php
```php
protected $fillable = [
    'action',
    'parkir_id',
    'user_id',
    'meta',
];

protected $casts = [
    'meta' => 'array',
];

public function parkir()
{
    return $this->belongsTo(Parkir::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}
```

## Langkah 5: Buat Controller

### AuthController
```bash
php artisan make:controller AuthController
```

### PageController
```bash
php artisan make:controller PageController
```

### ParkirController
```bash
php artisan make:controller ParkirController
```

### AuditLogController
```bash
php artisan make:controller AuditLogController
```

### Admin Controllers
```bash
php artisan make:controller Admin/DashboardController --resource
php artisan make:controller Admin/UserController --resource
php artisan make:controller Admin/SlotController --resource
php artisan make:controller Admin/ExportController
```

## Langkah 6: Setup Routes

Edit `routes/web.php`:
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParkirController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SlotController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES (Marketing pages - no login required)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'welcome'])->name('welcome');
Route::get('/home', [PageController::class, 'home'])->name('home');
Route::get('/fitur', [PageController::class, 'fitur'])->name('fitur');
Route::get('/lokasi', [PageController::class, 'lokasi'])->name('lokasi');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerProcess'])->name('register.process');

Route::get('/admin/login', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| PUBLIC PARKIR FLOW
|--------------------------------------------------------------------------
*/
Route::get('/parkir', [PageController::class, 'parkir'])->name('parkir');
Route::post('/parkir/mulai', [ParkirController::class, 'mulai'])->name('parkir.mulai');
Route::post('/parkir/selesai', [ParkirController::class, 'selesai'])->name('parkir.selesai');
Route::get('/parkir/receipt/{id}', [ParkirController::class, 'receipt'])->name('parkir.receipt');
Route::get('/parkir/receipt/{id}/pdf', [ParkirController::class, 'receiptPdf'])->name('parkir.receipt.pdf');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', App\Http\Middleware\IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/parkirs', [ParkirController::class, 'index'])->name('parkirs');
        Route::get('/parkirs/{id}', [ParkirController::class, 'show'])->name('parkirs.show');
        Route::post('/parkirs/{id}/mark-paid', [ParkirController::class, 'markPaid'])->name('parkirs.mark_paid');
        Route::delete('/parkirs/{id}', [ParkirController::class, 'destroy'])->name('parkirs.destroy');
        Route::get('/parkirs/{id}/receipt', [ParkirController::class, 'receipt'])->name('parkirs.receipt');
        Route::get('/parkirs/{id}/receipt/pdf', [ParkirController::class, 'receiptPdf'])->name('parkirs.receipt.pdf');

        Route::get('/slots', [SlotController::class, 'index'])->name('slots.index');
        Route::get('/slots/create', [SlotController::class, 'create'])->name('slots.create');
        Route::post('/slots', [SlotController::class, 'store'])->name('slots.store');
        Route::get('/slots/{id}/edit', [SlotController::class, 'edit'])->name('slots.edit');
        Route::put('/slots/{id}', [SlotController::class, 'update'])->name('slots.update');
        Route::delete('/slots/{id}', [SlotController::class, 'destroy'])->name('slots.destroy');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs');
        Route::get('/audit-logs/{id}', [AuditLogController::class, 'show'])->name('audit_logs.show');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggle_admin');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/reports', [ExportController::class, 'showPrintPreview'])->name('reports.index');
        Route::get('/reports/preview', [ExportController::class, 'showPrintPreview'])->name('reports.preview');
        Route::get('/export/csv', [ExportController::class, 'exportCSV'])->name('export.csv');
    });
```

## Langkah 7: Buat Middleware IsAdmin

```bash
php artisan make:middleware IsAdmin
```

Edit `app/Http/Middleware/IsAdmin.php`:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (!$user || !$user->is_admin) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
```

## Langkah 8: Buat Seeder

### SlotSeeder
```bash
php artisan make:seeder SlotSeeder
```

Edit `database/seeders/SlotSeeder.php`:
```php
<?php

namespace Database\Seeders;

use App\Models\Slot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlotSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $slots = [];

        // Create mobil slots (Slot 1-80)
        for ($i = 1; $i <= 80; $i++) {
            $slots[] = [
                'slot_number' => 'SLOT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'type' => 'mobil',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Create motor slots (Slot 81-180)
        for ($i = 81; $i <= 180; $i++) {
            $slots[] = [
                'slot_number' => 'SLOT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'type' => 'motor',
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($slots as $slot) {
            Slot::updateOrCreate(
                ['slot_number' => $slot['slot_number']],
                [
                    'type' => $slot['type'],
                    'status' => $slot['status'],
                ]
            );
        }
    }
}
```

### DatabaseSeeder
Edit `database/seeders/DatabaseSeeder.php`:
```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Get admin domains from .env
        $adminDomainsEnv = env('SPECIAL_ADMIN_DOMAINS', '');
        $adminEmails = array_map('trim', explode(',', $adminDomainsEnv));

        // Create admin users
        foreach ($adminEmails as $email) {
            if (!empty($email)) {
                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => ucfirst(strstr($email, '@', true)),
                        'password' => Hash::make('password'),
                        'is_admin' => true,
                    ]
                );
            }
        }

        // Create test regular user
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // Seed slots
        $this->call(SlotSeeder::class);
    }
}
```

## Langkah 9: Setup Frontend

### Install Dependencies
```bash
npm install
```

### Compile Assets
```bash
npm run build
```

## Langkah 10: Jalankan Project

### Migrate Database
```bash
php artisan migrate
```

### Seed Database
```bash
php artisan db:seed
```

### Jalankan Server
```bash
php artisan serve
```

### Akses Aplikasi
- Frontend: http://localhost:8000
- Admin: Login dengan email admin dari .env SPECIAL_ADMIN_DOMAINS

## Struktur File Utama

```
parkir67/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── AuthController.php
│   │   │   ├── PageController.php
│   │   │   ├── ParkirController.php
│   │   │   └── AuditLogController.php
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   └── Models/
│       ├── User.php
│       ├── Parkir.php
│       ├── Slot.php
│       └── AuditLog.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
└── .env
```

## Tips Development

1. **Testing**: Gunakan `php artisan test` untuk unit test
2. **Debugging**: Aktifkan APP_DEBUG=true di .env
3. **Queue**: Jika perlu background jobs, setup queue worker
4. **Cache**: Gunakan `php artisan config:cache` untuk production
5. **Security**: Update .env dengan password kuat dan domain admin

## Fitur Utama

- ✅ Sistem parkir otomatis dengan slot assignment
- ✅ Authentication dengan role admin/user
- ✅ Dashboard real-time untuk admin
- ✅ Export laporan CSV/PDF
- ✅ Audit logging untuk tracking
- ✅ Responsive UI dengan Tailwind CSS
- ✅ Receipt generation

Project ini siap digunakan untuk sistem parkir modern dengan fitur lengkap!