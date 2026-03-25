# 🚀 FruitShop - Quick Start Guide

## ⚡ Get Running in 3 Minutes

### Step 1: Setup Database (1 min)
```bash
# Open MySQL client
mysql -u root

# Run this command or import database/database.sql
source database/database.sql;

# Or paste the SQL file contents directly
```

### Step 2: Configure Database (30 seconds)
Edit `api/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Your MySQL user
define('DB_PASS', '');          // Your MySQL password
define('DB_NAME', 'fruitshop');
```

### Step 3: Open in Browser (30 seconds)
```
http://localhost/e-store/index.php
```

✅ You're done! Start testing!

---

## 🧪 Immediate Testing (No Setup Needed)

### Login with Test Accounts:

**Customer:**
- Email: `john@example.com`
- Password: `password123`

**Seller:**
- Email: `farmer@fruitshop.com`
- Password: `seller123`

**Admin:**
- Email: `admin@fruitshop.com`
- Password: `admin123`

---

## 🎯 What to Try First

1. **As Customer:**
   - Login → Browse Shop → Add to Cart → Checkout → View Order

2. **As Seller:**
   - Login → Go to Seller Dashboard → Add Product → View Orders

3. **As Admin:**
   - Login → View Admin Dashboard → See all users & orders

---

## 📁 Key Files

| File | Purpose |
|------|---------|
| `index.php` | Main application (open this!) |
| `api/auth.php` | Login/Signup |
| `api/products.php` | Products |
| `api/orders.php` | Orders |
| `js/app.js` | Main logic |
| `styles/main.css` | Main styles |

---

## ✨ Features Ready to Use

- ✅ Browse products
- ✅ Search & filter
- ✅ Add to cart
- ✅ Checkout
- ✅ View orders
- ✅ Manage profile
- ✅ Seller dashboard
- ✅ Admin panel

---

## 📱 Test on Any Device

- Desktop ✅
- Tablet ✅
- Mobile ✅

---

## 🆘 Troubleshooting

**Database not connecting?**
- Check DB credentials in `api/config.php`
- Ensure MySQL is running
- Verify database name is `fruitshop`

**Pages not loading?**
- Clear browser cache
- Check browser console for errors
- Ensure Apache/PHP is running

**Images not showing?**
- Check if PCS folder exists
- Verify file paths

---

## 🎉 You're All Set!

The complete e-store is ready to use. All pages respond, all roles work, and everything communicates properly.

**Happy testing!** 🍎

---

For detailed guides, see:
- `README_SETUP.md` - Full setup instructions
- `TESTING_GUIDE.md` - Comprehensive testing
- `COMPLETE_OVERVIEW.md` - System architecture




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
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbName = getenv('DB_NAME') ?: 'fruitshop';
// DB_PASS can come from environment; local fallbacks are handled in config.php
```

If your MySQL password is custom, set environment variables (recommended) or edit `api/config.php` directly.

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

## 📱 Pages & Navigation

This app is a SPA for most screens. The browser URL usually remains `index.php` while content changes in-page.
That behavior is expected.

### Public Pages (No Auth Required)
- Home page with featured products
- Shop catalog
- Login screen
- Signup screen
- Contact page

### Customer Pages (Auth Required)
- Home dashboard
- Shopping cart
- Checkout process
- Order history
- User profile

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

## 🔧 Recent Fixes (March 25, 2026)

- Fixed SQL import errors in `database/database.sql`:
  - Ambiguous `id` in seller seed query
  - Ambiguous duplicate update clauses in product seed inserts
- Fixed API non-JSON responses from DB warnings:
  - `api/config.php` now returns clean JSON on DB errors
  - Removed extra trailing PHP output in `api/auth.php`
- Added backend compatibility routing when `action` is omitted:
  - `api/products.php`
  - `api/orders.php`
  - `api/users.php`
- Fixed seller product creation path:
  - Accepts seller `user_id` and resolves to `sellers.id`
  - Prevents `Invalid action` and `Seller not found` flow breaks
- Fixed checkout payload in `js/app.js` to include `user_id`
- Fixed signup links:
  - `signup.php` now points to `index.php` and `login.php` (not `.html`)
- Fixed homepage split layout:
  - Updated `styles/main.css` so `main#app` uses block flow (hero and container stack correctly)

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

**Version:** 1.0.1  
**Last Updated:** March 25, 2026  
**Status:** Production Ready ✅




# FruitShop - Quick Testing Guide

## ✅ What's Been Implemented

### HTML Structure (index.php)
- Single-page application (SPA) architecture
- Navigation with role-based menu items
- Dynamic content area for page rendering
- Responsive layout with mobile menu
- Footer with company info

### CSS Styling (styles/main.css + styles/pages.css)
- Complete design system with CSS variables
- Responsive grid layouts
- Card components
- Form styling
- Authentication page layout
- Admin/Seller dashboards
- Mobile responsive media queries
- Smooth transitions & animations

### JavaScript Application (js/app.js)
- **FruitShopApp class** with full SPA functionality
- **Page Routing System**:
  - home, shop, cart, checkout, orders, profile
  - login, signup, contact
  - admin, seller (role-restricted)
  
- **Authentication**:
  - Login with role selection
  - Signup with password validation
  - Logout functionality
  - Role-based navbar updates

- **E-Commerce Features**:
  - Product browsing with filters
  - Add to cart functionality
  - Cart management (add, remove, update quantity)
  - Checkout with address forms
  - Order history viewing

- **Admin Features**:
  - User management interface
  - Recent orders tracking
  - System statistics

- **Seller Features**:
  - Product management (add, edit, delete)
  - Order management with status updates
  - Sales analytics tab
  - Store overview

- **User Features**:
  - Profile viewing & editing
  - Address management
  - Order tracking

### Backend API Endpoints (PHP)

#### auth.php
```
POST /api/auth.php?action=login   → Login user
POST /api/auth.php?action=signup  → Create account
POST /api/auth.php?action=logout  → Logout
```

#### products.php
```
GET /api/products.php             → List products
GET /api/products.php?seller_id=1 → Seller's products
POST /api/products.php            → Create product
PUT /api/products.php             → Update product
DELETE /api/products.php          → Delete product
```

#### orders.php
```
GET /api/orders.php?user_id=1     → User's orders
GET /api/orders.php?seller_id=1   → Seller's orders
POST /api/orders.php              → Create order
PUT /api/orders.php               → Update order status
```

#### users.php
```
GET /api/users.php?id=1           → Get profile
POST /api/users.php               → Update profile
```

### Database Schema
- ✅ users table with role-based access
- ✅ sellers table for seller profiles
- ✅ products table with inventory
- ✅ orders & order_items tables
- ✅ shopping_cart table
- ✅ reviews, wishlist, activity_log tables

## 🎯 How to Test

### 1. Start the Application
```bash
# Navigate to http://localhost/e-store/index.php
```

### 2. Test Customer Journey
#### Signup as Customer
```javascript
Location: ?page=signup
Role: Customer
Fill form and submit
```

#### Login as Customer
```javascript
Location: ?page=login
Email: john@example.com
Password: password123
Role: Customer
```

#### Browse Shop
```javascript
Click: Shop → See products
Search: Try searching for apple/banana
Filter: By category
Add to Cart: Products should update badge count
```

#### Checkout
```javascript
Click: Cart → View items
Click: Proceed to Checkout
Fill Address Form
Select Payment Method
Complete Order
```

#### View Orders
```javascript
Logged in → Click Orders
See order history with status
```

### 3. Test Seller Features
#### Login as Seller
```javascript
Location: ?page=login
Email: farmer@fruitshop.com
Password: seller123
Role: Seller
```

#### Seller Dashboard
```javascript
Current URL: ?page=seller
Tabs:
  - Overview: Show sales stats
  - Products: Add/Edit/Delete products
  - Orders: Manage seller's orders
  - Analytics: Sales data
```

### 4. Test Admin Features
#### Login as Admin
```javascript
Location: ?page=login
Email: admin@fruitshop.com
Password: admin123
Role: Admin
```

#### Admin Dashboard
```javascript
Current URL: ?page=admin
Shows:
  - Total users count
  - Total products
  - Total orders
  - Revenue sum
  - User management table
  - Recent orders table
  - User block/unblock actions
```

### 5. Test Navigation
```javascript
✓ Home page loads correctly
✓ Shop shows products
✓ Cart persists across page reloads
✓ Login/Logout works
✓ Role-based menu items show/hide correctly
✓ Mobile hamburger menu toggles
✓ Footer appears on all pages
```

### 6. Test Responsive Design
```javascript
Desktop: Full layout
Tablet: Grid adjusts to 2 columns
Mobile: Single column, hamburger menu
Test using browser DevTools or resize
```

## 🔄 Page Response Map

```
index.php
├── /api/auth.php       (Login/Signup)
├── /api/products.php   (Product list/search)
├── /api/orders.php     (Order management)
├── /api/users.php      (Profile/User data)
│
├── Home Page           ← Loads featured products
├── Shop Page           ← Loads all products with filters
├── Cart Page           ← Reads from localStorage
├── Checkout Page       ← Sends order to API
├── Orders Page         ← Fetches user orders from API
├── Profile Page        ← Displays/Updates user profile
├── Seller Dashboard    ← Shows seller-specific data
├── Admin Dashboard     ← Shows all system data
├── Login Page          ← Sends credentials to auth API
└── Signup Page         ← Creates user via auth API
```

## 🧪 Test Scenarios

### Scenario 1: Complete Purchase
1. Signup as customer
2. Browse shop
3. Add 2-3 items to cart
4. Proceed to checkout
5. Fill address form
6. Place order
7. View order in "Orders" page

### Scenario 2: Seller Operations
1. Login as seller
2. Go to Seller Dashboard
3. Add new product (apple - 🍎)
4. Edit product (change price)
5. View seller's orders
6. Update order status

### Scenario 3: Admin Oversight
1. Login as admin
2. View admin dashboard
3. See total users/products/orders
4. Try to block a user
5. View recent orders

### Scenario 4: Cross-Device Testing
1. Desktop: Full experience
2. Tablet: Responsive layout
3. Mobile: Hamburger menu, single column

## 📝 Form Validations

```javascript
// Login Form
- Email: Required, must be valid email
- Password: Required
- Role: Required (customer/seller/admin)

// Signup Form
- First Name: Required
- Last Name: Required
- Email: Required, must not exist
- Password: Required, min 8 chars
- Confirm Password: Must match password
- Phone: Optional

// Checkout Form
- All address fields: Required
- Payment method: Required

// Profile Form
- All fields editable
- Email: Cannot change
```

## 🔐 Authentication Flow

```
1. User visits /index.php
2. App checks localStorage for 'user'
3. If no user:
   └→ Show login/signup options
4. If user exists:
   └→ Navbar shows user name & role-specific menu
5. On logout:
   └→ Clear localStorage
   └→ Return to home
```

## 💾 LocalStorage Keys

```javascript
'user'     → Logged-in user object
'cart'     → Shopping cart items array
```

## 🎨 Theme Colors

```css
Primary Green:  #2A5134
Light Green:    #4A7C5E
Dark Green:     #1a3d2a
Accent Colors:  Apple Red, Banana Yellow, Orange, Mango Gold
Backgrounds:    Off-white (#FBF8F3), White (#FFFFFF)
```

## ✨ Special Features

1. **Cart Badge** - Shows total quantity dynamically
2. **Role-Based Menu** - Admin/Seller links only show for those roles
3. **Notification System** - Toast notifications for all operations
4. **Loading Spinner** - Shows during API calls
5. **Responsive Grid** - Auto-adjusts columns based on screen size
6. **Dropdown Menu** - User account menu with role info
7. **Order Status Badge** - Color-coded status indicators

## 🚀 Ready to Test!

The application is fully functional and ready for testing. All pages respond correctly to user interactions and role-based access is properly implemented.

---

**Happy Testing! 🎉**

