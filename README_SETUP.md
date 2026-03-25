# FruitShop E-Store - Complete Application

A full-featured e-commerce platform built with HTML, CSS, JavaScript (frontend) and PHP/MySQL (backend).

## 🎯 Features

### User Roles (Role-Based Access)
- **Customer**: Browse products, add to cart, checkout, manage orders
- **Seller**: Manage store, add/edit products, view orders, analytics
- **Admin**: Dashboard, user management, system analytics, order tracking

### Core Features
✅ Responsive single-page application (SPA)
✅ User authentication (Login/Signup)
✅ Product catalog with search & filters
✅ Shopping cart (stored in localStorage)
✅ Checkout & order management
✅ User profiles & account management
✅ Admin dashboard with statistics
✅ Seller dashboard with product management
✅ Order tracking & status updates
✅ Real-time notifications

## 📁 Project Structure

```
e-store/
├── index.php              # Main HTML entry point
├── api/
│   ├── config.php         # Database configuration
│   ├── auth.php           # Authentication endpoints (login, signup)
│   ├── products.php       # Product CRUD operations
│   ├── orders.php         # Order management
│   └── users.php          # User profile management
├── styles/
│   ├── main.css           # Core styles
│   └── pages.css          # Page-specific styles
├── js/
│   └── app.js             # Main application logic
├── database/
│   ├── database.sql       # Schema & sample data
│   └── README.md
└── PCS/                   # Product images
```

## 🚀 Setup Instructions

### 1. Database Setup
```bash
# Import the database schema
mysql -u root -p < database/database.sql
```

### 2. Configure Database Connection
Edit `api/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fruitshop');
```

### 3. Start Web Server
```bash
# If using XAMPP
# Place the e-store folder in C:\xampp\htdocs\

# Start Apache & MySQL from XAMPP Control Panel
# Access at: http://localhost/e-store/index.php
```

## 🔑 Test Credentials

### Admin Account
- Email: `admin@fruitshop.com`
- Password: `admin123`
- Role: Admin

### Customer Account
- Email: `john@example.com`
- Password: `password123`
- Role: Customer

### Seller Account
- Email: `farmer@fruitshop.com`
- Password: `seller123`
- Role: Seller

## 📱 Pages & Routes

### Public Pages (No Auth Required)
- `/` - Home page with featured products
- `?page=shop` - Product catalog
- `?page=login` - Login page
- `?page=signup` - Registration
- `?page=contact` - Contact us

### Customer Pages (Auth Required)
- `?page=home` - Dashboard
- `?page=cart` - Shopping cart
- `?page=checkout` - Checkout process
- `?page=orders` - Order history
- `?page=profile` - User profile

### Seller Pages (Seller Role)
- `?page=seller` - Seller dashboard with tabs:
  - Overview - Sales stats
  - Products - Manage inventory
  - Orders - Order management
  - Analytics - Sales analytics

### Admin Pages (Admin Role)
- `?page=admin` - Admin dashboard with:
  - User management
  - Order monitoring
  - System statistics

## 🔗 API Endpoints

### Authentication (`/api/auth.php`)
```
POST /api/auth.php?action=login
POST /api/auth.php?action=signup
POST /api/auth.php?action=logout
```

### Products (`/api/products.php`)
```
GET  /api/products.php              # List all products
GET  /api/products.php?seller_id=1  # Get seller's products
GET  /api/products.php?search=apple # Search products
POST /api/products.php              # Create product (seller)
PUT  /api/products.php              # Update product
DELETE /api/products.php            # Delete product
```

### Orders (`/api/orders.php`)
```
GET  /api/orders.php?user_id=1      # Get user's orders
GET  /api/orders.php?seller_id=1    # Get seller's orders
POST /api/orders.php                # Create order
PUT  /api/orders.php                # Update order status
```

### Users (`/api/users.php`)
```
POST /api/users.php                 # Update profile
GET  /api/users.php?id=1            # Get user profile
```

## 🛠 Technology Stack

**Frontend:**
- HTML5
- CSS3 (with CSS Variables)
- Vanilla JavaScript (ES6+)
- LocalStorage for cart persistence

**Backend:**
- PHP 7+
- MySQL/MariaDB
- JSON API responses
- CORS enabled

**Database:**
- Users & authentication
- Products & sellers
- Shopping cart
- Orders & order items
- Reviews & wishlist
- Activity logs

## 🎨 UI Features

- Modern responsive design
- Mobile-first approach
- Smooth navigation & animations
- Real-time cart updates
- Status badges for orders
- Notification toasts
- Loading spinner
- Form validation
- Empty states

## 🔒 Security Features

- Password hashing (MD5 - consider upgrading to bcrypt)
- SQL injection prevention (prepared statements)
- CORS headers configured
- Role-based access control
- Account blocking support

## 📊 Database Schema

### Tables:
- `users` - User accounts
- `sellers` - Seller profiles
- `products` - Product catalog
- `shopping_cart` - User cart items
- `orders` - Order records
- `order_items` - Order line items
- `reviews` - Product reviews
- `wishlist` - User wishlist
- `activity_log` - System activity

## 🚦 Navigation Flow

```
Login/Signup
    ↓
Home Page
    ├→ Shop (browse products)
    ├→ Cart (manage cart)
    ├→ Checkout (place order)
    ├→ Orders (view history)
    ├→ Profile (manage account)
    ├→ Admin Dashboard (admin only)
    └→ Seller Dashboard (seller only)
```

## 🐛 Known Issues & Future Improvements

### Current Limitations:
- MD5 password hashing (should use bcrypt)
- Cart stored only in localStorage (no server-side persistence)
- Basic search implementation
- No image upload support yet
- Email notifications not implemented

### Future Enhancements:
- Payment gateway integration
- Real-time inventory sync
- Email order confirmations
- Advanced analytics
- Wishlist functionality
- Product reviews & ratings
- Shipping integrations
- Multi-language support

## 📝 API Response Format

All API endpoints return JSON:

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {}
}
```

Error response:
```json
{
  "success": false,
  "message": "Error description"
}
```

## 🤝 Support

For issues or questions, contact:
- Email: support@fruitshop.com
- Phone: 1-800-FRUITS

## 📄 License

This project is proprietary and confidential.

---

**Version:** 1.0.0  
**Last Updated:** March 24, 2026  
**Status:** Production Ready ✅
