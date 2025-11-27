# API Documentation - CycleStore

## Admin Panel Endpoints

Base URL: `http://localhost:8000/admin`

### Authentication
- `GET /admin/login` - Login page
- `POST /admin/logout` - Logout

### Dashboard
- `GET /admin` - Dashboard page

### Categories Management
- `GET /admin/categories` - List all categories
- `GET /admin/categories/create` - Create category form
- `POST /admin/categories` - Store new category
- `GET /admin/categories/{id}/edit` - Edit category form
- `PUT /admin/categories/{id}` - Update category
- `DELETE /admin/categories/{id}` - Delete category

### Products Management
- `GET /admin/products` - List all products
- `GET /admin/products/create` - Create product form
- `POST /admin/products` - Store new product
- `GET /admin/products/{id}/edit` - Edit product form
- `PUT /admin/products/{id}` - Update product
- `DELETE /admin/products/{id}` - Delete product

### Shield (Roles & Permissions)
- `GET /admin/shield/roles` - List all roles
- `GET /admin/shield/roles/create` - Create role form
- `POST /admin/shield/roles` - Store new role
- `GET /admin/shield/roles/{id}` - View role details
- `GET /admin/shield/roles/{id}/edit` - Edit role form
- `PUT /admin/shield/roles/{id}` - Update role
- `DELETE /admin/shield/roles/{id}` - Delete role

## Data Models

### Category
```json
{
  "id": 1,
  "name": "Mountain Bikes",
  "slug": "mountain-bikes",
  "created_at": "2025-11-27T05:38:12.000000Z",
  "updated_at": "2025-11-27T05:38:12.000000Z"
}
```

### Product
```json
{
  "id": 1,
  "category_id": 1,
  "name": "Trek Marlin 7",
  "description": "A versatile mountain bike for trail riding",
  "price": "12500000.00",
  "stock": 5,
  "image": "products/trek-marlin-7.jpg",
  "created_at": "2025-11-27T05:38:12.000000Z",
  "updated_at": "2025-11-27T05:38:12.000000Z",
  "category": {
    "id": 1,
    "name": "Mountain Bikes",
    "slug": "mountain-bikes"
  }
}
```

### User
```json
{
  "id": 1,
  "name": "Admin",
  "email": "admin@cyclestore.com",
  "email_verified_at": null,
  "created_at": "2025-11-27T05:38:12.000000Z",
  "updated_at": "2025-11-27T05:38:12.000000Z",
  "roles": [
    {
      "id": 1,
      "name": "super_admin",
      "guard_name": "web"
    }
  ]
}
```

## Future API Endpoints (untuk Frontend Customer)

### Public API (akan dikembangkan)
- `GET /api/categories` - List categories
- `GET /api/products` - List products with filters
- `GET /api/products/{id}` - Product detail
- `POST /api/cart` - Add to cart
- `POST /api/checkout` - Checkout process

## Notes

- Semua endpoint admin memerlukan autentikasi
- Permissions dikelola oleh Filament Shield
- File upload untuk gambar produk disimpan di `storage/app/public/products`
- Format harga dalam Rupiah (IDR)
