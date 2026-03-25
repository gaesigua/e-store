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
