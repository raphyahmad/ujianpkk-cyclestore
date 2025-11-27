# CycleStore - E-Commerce Toko Sepeda

Aplikasi sistem informasi e-commerce untuk toko sepeda yang dibangun dengan Laravel 12 dan Filament v4.

## Tech Stack

- **Framework**: Laravel 12
- **Admin Panel**: Filament v4.x
- **Role & Permission**: Spatie Laravel Permission + Filament Shield
- **Database**: SQLite (default)

## Fitur

### Admin Dashboard (Filament)

1. **Manajemen Kategori**
   - CRUD kategori produk
   - Field: name, slug
   - Auto-generate slug dari name

2. **Manajemen Produk**
   - CRUD produk sepeda
   - Field: name, category, description, price, stock, image
   - Relasi dengan kategori
   - Upload gambar produk
   - Filter berdasarkan kategori

3. **Role & Permission (Filament Shield)**
   - 3 Role: Super Admin, Staff, Customer
   - Manajemen permissions per resource
   - Manajemen users dan roles

## Instalasi

1. Clone repository
```bash
git clone <repository-url>
cd cyclestore
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Jalankan migrasi dan seeder
```bash
php artisan migrate
php artisan db:seed
```

5. Build assets
```bash
npm run build
```

6. Jalankan aplikasi
```bash
php artisan serve
```

## Login Admin

Akses admin panel di: `http://localhost:8000/admin`

**Kredensial Default:**
- Email: `admin@cyclestore.com`
- Password: `password`

## Struktur Database

### Table: categories
- id
- name
- slug (unique)
- timestamps

### Table: products
- id
- category_id (foreign key)
- name
- description (nullable)
- price (decimal)
- stock (integer)
- image (nullable)
- timestamps

### Table: users (dengan Spatie Permission)
- id
- name
- email
- password
- timestamps

## Roles & Permissions

### Roles
1. **super_admin** - Akses penuh ke semua fitur
2. **staff** - Akses terbatas untuk manajemen produk dan kategori
3. **customer** - Akses untuk melihat produk (untuk pengembangan frontend)

### Permissions
Permissions otomatis di-generate oleh Filament Shield untuk setiap resource:
- view_any, view, create, update, delete, restore, force_delete

## Pengembangan Selanjutnya

- [ ] Frontend untuk customer
- [ ] Shopping cart
- [ ] Checkout & payment
- [ ] Order management
- [ ] Reporting & analytics

## License

MIT License
