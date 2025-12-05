# PENDMA Admin Login System

## Overview
Sistem login admin telah berhasil dibuat dengan database MySQL untuk keamanan aplikasi PENDMA.

## Akses Login

**URL**: [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)

### Kredensial Default

**Admin**:
- Email: `admin@pendma.id`
- Password: `password123`
- Role: Admin

**Moderator**:
- Email: `moderator@pendma.id`
- Password: `password123`
- Role: Moderator

## Fitur Sistem

### 1. Authentication
- ✅ Login dengan email dan password
- ✅ Validasi password dengan bcrypt hashing
- ✅ Proteksi route dengan middleware `auth.admin`
- ✅ Session management
- ✅ Logout functionality
- ✅ Tracking last login time

### 2. Database Structure

**Table: admins**
```
- id (Primary Key)
- nama (Admin Name)
- email (Unique)
- password (Encrypted with bcrypt)
- role (admin | moderator)
- is_active (Boolean - untuk disable akun jika diperlukan)
- last_login (Timestamp - untuk tracking aktivitas)
- timestamps (created_at, updated_at)
```

### 3. Dashboard Admin
**URL**: [http://127.0.0.1:8000/admin/dashboard](http://127.0.0.1:8000/admin/dashboard)

Features:
- 📊 Summary statistics (Total Layanan, Pengumuman, Permohonan, Admin)
- 🔗 Link ke halaman website (Lihat Website)
- 📋 Menu placeholder untuk fitur-fitur yang akan datang:
  - Kelola Layanan
  - Kelola Pengumuman
  - Lihat Permohonan
  - Kelola Admin
  - Pengaturan
- ℹ️ Informasi sistem (Laravel Version, PHP Version, Environment, Database)
- 🚪 Tombol Logout

## File Structure

### Controllers
- `app/Http/Controllers/AuthController.php` - Login, Logout, Dashboard Logic

### Models
- `app/Models/Admin.php` - Admin model dengan authentication

### Middleware
- `app/Http/Middleware/AdminAuth.php` - Guard untuk proteksi admin routes

### Views
- `resources/views/auth/login.blade.php` - Login form
- `resources/views/admin/dashboard.blade.php` - Admin dashboard

### Database
- `database/migrations/2025_11_25_000001_create_admins_table.php` - Migration
- `database/seeders/AdminSeeder.php` - Seeder untuk data default admin

### Configuration
- `config/auth.php` - Updated dengan admin guard dan provider
- `app/Http/Kernel.php` - Registered `auth.admin` middleware
- `routes/web.php` - Admin auth routes

## Routes

```php
GET  /admin/login          - Login form
POST /admin/login          - Process login
POST /admin/logout         - Logout
GET  /admin/dashboard      - Admin dashboard (protected)
```

## Security Features

✅ **Password Hashing**: Menggunakan bcrypt algorithm
✅ **CSRF Protection**: Laravel CSRF token validation
✅ **Session Management**: Secure session handling
✅ **Account Status Check**: Hanya user dengan is_active=true bisa login
✅ **Email Validation**: Email format validation
✅ **Middleware Protection**: Route protection dengan middleware

## How to Login

1. Klik tombol "🔐 Admin" di navbar header
2. Masukkan email: `admin@pendma.id`
3. Masukkan password: `password123`
4. Klik tombol "🔓 Login"
5. Akan redirect ke dashboard

## Modifikasi Admin User

### Menambah Admin Baru
```bash
php artisan tinker
> use App\Models\Admin;
> Admin::create([
>   'nama' => 'New Admin',
>   'email' => 'new@pendma.id',
>   'password' => bcrypt('password123'),
>   'role' => 'admin',
>   'is_active' => true
> ]);
```

### Mengubah Password
```bash
php artisan tinker
> use App\Models\Admin;
> $admin = Admin::where('email', 'admin@pendma.id')->first();
> $admin->password = bcrypt('newpassword');
> $admin->save();
```

### Disable Akun
```bash
php artisan tinker
> use App\Models\Admin;
> $admin = Admin::where('email', 'admin@pendma.id')->first();
> $admin->is_active = false;
> $admin->save();
```

## Next Steps

Fitur-fitur yang dapat dikembangkan:
- [ ] Kelola Layanan (CRUD)
- [ ] Kelola Pengumuman (CRUD)
- [ ] Manajemen Permohonan/Submission
- [ ] Manajemen Admin & Role
- [ ] Dashboard Analytics
- [ ] Export Reports
- [ ] Email Notifications
- [ ] Forgot Password Feature
- [ ] Two-Factor Authentication
- [ ] Audit Logs

## Troubleshooting

### "Akun admin ini tidak aktif"
Solusi: Update is_active field ke true di database

### "Email atau password tidak sesuai"
Solusi: Verifikasi credential dan periksa database

### Lupa password
Solusi: Gunakan tinker untuk reset password (lihat bagian "Modifikasi Admin User")

## Notes
- Data admin disimpan di `laravel` database di `admins` table
- Password selalu di-encrypt dengan bcrypt, jangan pernah disimpan plain text
- Sistem saat ini menggunakan session-based authentication (bisa di-upgrade ke token-based nanti)
