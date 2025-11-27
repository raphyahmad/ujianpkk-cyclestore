# Quick Start Guide - CycleStore

## 🚀 Instalasi Cepat

### 1. Clone & Install
```bash
cd cyclestore
composer install
npm install
```

### 2. Setup Database
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 3. Build & Run
```bash
npm run build
php artisan serve
```

### 4. Login Admin
Buka browser: `http://localhost:8000/admin`

**Login:**
- Email: `admin@cyclestore.com`
- Password: `password`

## 📱 Fitur yang Tersedia

### 1. Manajemen Kategori
- Klik menu "Categories" di sidebar
- Klik "New category" untuk tambah kategori baru
- Isi nama kategori, slug akan otomatis ter-generate
- Klik "Create" untuk menyimpan

### 2. Manajemen Produk
- Klik menu "Products" di sidebar
- Klik "New product" untuk tambah produk baru
- Isi form:
  - Pilih kategori dari dropdown
  - Masukkan nama produk
  - Isi deskripsi (opsional)
  - Masukkan harga (dalam Rupiah)
  - Masukkan stok
  - Upload gambar produk (opsional)
- Klik "Create" untuk menyimpan

### 3. Manajemen Role & Permission
- Klik menu "Shield" di sidebar
- Pilih "Roles" untuk melihat daftar role
- Klik role untuk edit permissions
- Pilih "Users" untuk assign role ke user

## 🎯 Sample Data

Aplikasi sudah dilengkapi dengan sample data:
- 5 Kategori sepeda
- 4 Produk sepeda
- 3 Roles (super_admin, staff, customer)
- 1 Super admin user

## 🔧 Command Berguna

### Membuat User Baru
```bash
php artisan tinker
```
```php
$user = \App\Models\User::create([
    'name' => 'Staff User',
    'email' => 'staff@cyclestore.com',
    'password' => bcrypt('password')
]);
$user->assignRole('staff');
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

### Clear Cache
```bash
php artisan optimize:clear
```

### Generate Permissions Baru
```bash
php artisan shield:generate --all
```

## 📚 Dokumentasi Lengkap

- `README.md` - Overview & instalasi
- `SETUP.md` - Setup detail & struktur
- `API.md` - Dokumentasi endpoint
- `IMPLEMENTATION.md` - Checklist implementasi

## ⚠️ Troubleshooting

### Error: "No such table"
```bash
php artisan migrate
```

### Error: Permission denied
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Class not found
```bash
composer dump-autoload
```

## 🎉 Selamat!

Aplikasi CycleStore sudah siap digunakan. Silakan explore fitur-fitur yang tersedia di admin panel.
