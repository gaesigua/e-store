<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FruitShop - Fresh Organic Fruits Delivered</title>
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/pages.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo"> REMMY FRUT</div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="#" data-page="home" class="nav-link">Home</a></li>
                <li><a href="#" data-page="shop" class="nav-link">Shop</a></li>
                <li><a href="#" data-page="cart" class="nav-link">Cart <span id="cartCount" class="badge">0</span></a></li>
                <li><a href="#" data-page="orders" class="nav-link">Orders</a></li>
                <li id="adminLink" style="display:none;"><a href="#" data-page="admin" class="nav-link">Admin</a></li>
                <li id="sellerLink" style="display:none;"><a href="#" data-page="seller" class="nav-link">Seller</a></li>
                <li id="userMenu">
                    <a href="#" class="nav-link">👤 Account</a>
                    <div class="dropdown-menu">
                        <a href="#" data-page="profile" class="dropdown-link">My Profile</a>
                        <a href="#" id="logoutBtn" class="dropdown-link">Logout</a>
                        <a href="#" data-page="login" class="dropdown-link" id="loginLink">Login</a>
                    </div>
                </li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main id="app">
        <!-- Pages will be loaded here -->
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>About Us</h4>
                <p>Fresh & organic fruits delivered to your door. Quality assured since 2024.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#" data-page="shop">Products</a></li>
                    <li><a href="#" data-page="contact">Contact</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p>Email: info@fruitshop.com</p>
                <p>Phone: 1-800-FRUITS</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 FruitShop. All rights reserved.</p>
        </div>
    </footer>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="loading-spinner">
        <div class="spinner"></div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="notification"></div>

    <script src="js/app.js"></script>
</body>
</html>