# Setup Guide - CycleStore

## Struktur Aplikasi

### Models
- `app/Models/Category.php` - Model untuk kategori produk
- `app/Models/Product.php` - Model untuk produk sepeda
- `app/Models/User.php` - Model user dengan Spatie Permission

### Filament Resources

#### Categories
- `app/Filament/Resources/Categories/CategoryResource.php`
- `app/Filament/Resources/Categories/Schemas/CategoryForm.php` - Form definition
- `app/Filament/Resources/Categories/Tables/CategoriesTable.php` - Table definition
- `app/Filament/Resources/Categories/Pages/` - Pages (List, Create, Edit)

#### Products
- `app/Filament/Resources/Products/ProductResource.php`
- `app/Filament/Resources/Products/Schemas/ProductForm.php` - Form definition
- `app/Filament/Resources/Products/Tables/ProductsTable.php` - Table definition
- `app/Filament/Resources/Products/Pages/` - Pages (List, Create, Edit)

### Migrations
- `database/migrations/2025_11_27_053738_create_permission_tables.php` - Spatie Permission tables
- `database/migrations/2025_11_27_053812_create_categories_table.php` - Categories table
- `database/migrations/2025_11_27_053815_create_products_table.php` - Products table

### Seeders
- `database/seeders/RoleSeeder.php` - Seed roles dan super admin user
- `database/seeders/CategorySeeder.php` - Seed sample categories

## Konfigurasi

### Filament Shield
Shield sudah dikonfigurasi di `app/Providers/Filament/AdminPanelProvider.php`

Untuk generate permissions baru setelah membuat resource:
```bash
php artisan shield:generate --all
```

### Storage untuk Upload Gambar
Jika ingin menggunakan public storage untuk gambar produk:
```bash
php artisan storage:link
```

## Command Berguna

### Generate Resource Baru
```bash
php artisan make:filament-resource NamaModel --generate
```

### Generate Permissions untuk Resource Baru
```bash
php artisan shield:generate --all
```

### Clear Cache
```bash
php artisan optimize:clear
```

### Membuat User Baru via Tinker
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

## Testing

Untuk test aplikasi:
1. Jalankan server: `php artisan serve`
2. Akses: `http://localhost:8000/admin`
3. Login dengan kredensial super admin
4. Test CRUD untuk Categories dan Products
5. Test Role & Permission management

## Troubleshooting

### Error: "No such table"
Jalankan migrasi:
```bash
php artisan migrate
```

### Error: Permission denied untuk upload
Pastikan folder storage writable:
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Class not found
Clear autoload:
```bash
composer dump-autoload
```
