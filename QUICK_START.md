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
