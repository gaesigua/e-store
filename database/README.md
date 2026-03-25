# FruitShop E-Commerce Database Setup Guide

## Database Structure Overview

The FruitShop database includes the following tables:

### Core Tables
- **users** — User accounts (customers, sellers, admins)
- **sellers** — Extended seller profile information
- **products** — Product listings from sellers
- **shopping_cart** — User shopping cart items
- **orders** — Customer orders
- **order_items** — Individual items in each order
- **reviews** — Product reviews and ratings
- **wishlist** — User wishlist items
- **activity_log** — Platform activity tracking

## Installation Steps

### Step 1: Create Database

1. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
2. Click on "New" to create a new database
3. Database name: `fruitshop`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 2: Import SQL Schema

1. In phpMyAdmin, select the `fruitshop` database
2. Click on "Import" tab
3. Click "Browse" and select the `database/database.sql` file
4. Click "Go" to execute

**Or use command line:**

```bash
mysql -u root -p < C:\xampp\htdocs\e-store\database\database.sql
```

(Leave password empty if not set)

### Step 3: Verify Installation

1. In phpMyAdmin, click on `fruitshop` database
2. You should see all tables listed:
   - users
   - sellers
   - products
   - shopping_cart
   - orders
   - order_items
   - reviews
   - wishlist
   - activity_log

## Sample Data

The database comes with pre-populated sample data:

**Admin Account:**
- Email: `admin@fruitshop.com`
- Password: `admin123`
- Role: Admin

**Seller Account:**
- Email: `farmer@fruitshop.com`
- Password: `seller123`
- Role: Seller
- Store: Fresh Fruits Farm

**Customer Account:**
- Email: `john@example.com`
- Password: `password123`
- Role: Customer

**Sample Products:**
- Fresh Apples - $2.50 (100 in stock)
- Ripe Bananas - $1.50 (150 in stock)
- Sweet Oranges - $3.00 (80 in stock)

## API Endpoints

### User Endpoints (`/api/users.php`)

**Register User**
```
POST /api/users.php?action=register
Body: {
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "password": "password123",
  "role": "customer"
}
```

**Login User**
```
POST /api/users.php?action=login
Body: {
  "email": "john@example.com",
  "password": "password123"
}
```

**Get All Users (Admin)**
```
GET /api/users.php?action=get_all
```

**Update User Role (Admin)**
```
POST /api/users.php?action=update_role&id=2
Body: {
  "role": "seller"
}
```

**Block User (Admin)**
```
POST /api/users.php?action=block_user&id=2
Body: {
  "is_blocked": true
}
```

### Product Endpoints (`/api/products.php`)

**Create Product (Seller)**
```
POST /api/products.php?action=create
Body: {
  "seller_id": 1,
  "name": "Fresh Apples",
  "description": "Crisp red apples",
  "price": 2.50,
  "quantity_in_stock": 100,
  "emoji_icon": "🍎",
  "category": "fruits"
}
```

**Get Product**
```
GET /api/products.php?action=get&id=1
```

**List All Products**
```
GET /api/products.php?action=list&page=1&limit=20
```

**Search Products**
```
GET /api/products.php?action=search&q=apple&category=fruits
```

**Get Seller's Products**
```
GET /api/products.php?action=seller_products&seller_id=1
```

**Update Product**
```
POST /api/products.php?action=update&id=1
Body: {
  "price": 3.00,
  "quantity_in_stock": 150
}
```

**Delete Product**
```
DELETE /api/products.php?action=delete&id=1
```

### Order Endpoints (`/api/orders.php`)

**Create Order**
```
POST /api/orders.php?action=create_order
Body: {
  "user_id": 2,
  "items": [
    {"product_id": 1, "seller_id": 1, "name": "Apples", "price": 2.50, "quantity": 5}
  ],
  "shipping_address": "123 Main St",
  "billing_address": "123 Main St",
  "payment_method": "card"
}
```

**Get Order**
```
GET /api/orders.php?action=get_order&id=1
```

**List User Orders**
```
GET /api/orders.php?action=list_orders&user_id=2&status=pending
```

**Update Order Status**
```
POST /api/orders.php?action=update_order_status&id=1
Body: {
  "status": "shipped"
}
```

### Shopping Cart Endpoints (`/api/orders.php`)

**Add to Cart**
```
POST /api/orders.php?action=add_to_cart
Body: {
  "user_id": 2,
  "product_id": 1,
  "quantity": 3
}
```

**Get Cart**
```
GET /api/orders.php?action=get_cart&user_id=2
```

**Remove from Cart**
```
DELETE /api/orders.php?action=remove_from_cart&user_id=2&product_id=1
```

**Clear Cart**
```
DELETE /api/orders.php?action=clear_cart&user_id=2
```

## Database Credentials

Default credentials (XAMPP):
- Host: `localhost`
- User: `root`
- Password: (empty)
- Database: `fruitshop`

**To change credentials, edit `/api/config.php`:**

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fruitshop');
```

## Testing with cURL

```bash
# Register new user
curl -X POST http://localhost/e-store/api/users.php?action=register \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Jane","last_name":"Smith","email":"jane@example.com","password":"pass123","role":"customer"}'

# Login
curl -X POST http://localhost/e-store/api/users.php?action=login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@fruitshop.com","password":"admin123"}'

# List products
curl http://localhost/e-store/api/products.php?action=list
```

## Backup & Restore

**Backup Database:**
```bash
mysqldump -u root fruitshop > C:\xampp\mysql\backup\fruitshop_backup.sql
```

**Restore Database:**
```bash
mysql -u root fruitshop < C:\xampp\mysql\backup\fruitshop_backup.sql
```

## Integration with Frontend

The frontend files (login.php, signup.php, seller-dashboard.php, admin-dashboard.php) currently use localStorage. To integrate with the database API:

1. Replace localStorage calls with API calls using fetch()
2. Update JavaScript in auth.js to call `/api/users.php?action=login`
3. Update seller-dashboard.php to call `/api/products.php?action=seller_products`
4. Update cart functionality to use `/api/orders.php` endpoints

Example fetch call:

```javascript
// Instead of localStorage
// Get all users but call API
const response = await fetch('http://localhost/e-store/api/users.php?action=get_all');
const data = await response.json();
console.log(data);
```

## Next Steps

1. ✅ Database created and configured
2. ✅ API endpoints ready
3. ⏳ Integrate API with frontend forms
4. ⏳ Add error handling in API responses
5. ⏳ Implement authentication tokens/sessions
6. ⏳ Add input validation and sanitization
7. ⏳ Implement user roles and permissions

## Support

For configuration issues, check:
- `api/config.php` — Database connection settings
- `database/database.sql` — Schema and sample data
- Browser DevTools Console — API response errors
- XAMPP MySQL service is running

