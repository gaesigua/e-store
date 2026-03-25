/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
/* FRUITSHOP - MAIN APPLICATION */
/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */

class FruitShopApp {
    constructor() {
        this.user = JSON.parse(localStorage.getItem('user')) || null;
        this.cart = JSON.parse(localStorage.getItem('cart')) || [];
        this.currentPage = 'home';
        this.API_URL = 'http://localhost/e-store/api';
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadStoredData();
        this.navigateToPage(this.user ? 'home' : 'home');
        this.updateNavbar();
    }

    setupEventListeners() {
        // Navigation
        document.querySelectorAll('[data-page]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = e.currentTarget.dataset.page;
                this.navigateToPage(page);
            });
        });

        // Hamburger menu
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('#navMenu');
        if (hamburger) {
            hamburger.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });
        }

        // Logout
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.logout();
            });
        }

        // User menu dropdown
        const userMenu = document.getElementById('userMenu');
        if (userMenu) {
            userMenu.addEventListener('click', (e) => {
                if (e.target.matches('a:first-child')) {
                    e.preventDefault();
                    const dropdown = userMenu.querySelector('.dropdown-menu');
                    dropdown.classList.toggle('show');
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const userMenu = document.getElementById('userMenu');
            if (userMenu && !userMenu.contains(e.target)) {
                userMenu.querySelector('.dropdown-menu')?.classList.remove('show');
            }
        });
    }

    loadStoredData() {
        this.user = JSON.parse(localStorage.getItem('user')) || null;
        this.cart = JSON.parse(localStorage.getItem('cart')) || [];
        this.updateCartCount();
    }

    navigateToPage(page) {
        // Hide loading spinner
        document.getElementById('loadingSpinner').classList.remove('show');

        // Close mobile menu
        document.querySelector('#navMenu')?.classList.remove('active');

        // Update active nav link
        document.querySelectorAll('[data-page]').forEach(link => {
            link.classList.remove('active');
            if (link.dataset.page === page) {
                link.classList.add('active');
            }
        });

        this.currentPage = page;

        // Route to appropriate page
        const app = document.getElementById('app');
        
        switch (page) {
            case 'home':
                this.renderHome();
                break;
            case 'shop':
                this.renderShop();
                break;
            case 'cart':
                this.renderCart();
                break;
            case 'checkout':
                this.checkAuth() ? this.renderCheckout() : this.navigateToPage('login');
                break;
            case 'orders':
                this.checkAuth() ? this.renderOrders() : this.navigateToPage('login');
                break;
            case 'profile':
                this.checkAuth() ? this.renderProfile() : this.navigateToPage('login');
                break;
            case 'admin':
                this.checkAuth() && this.user.role === 'admin' ? this.renderAdmin() : this.navigateToPage('home');
                break;
            case 'seller':
                this.checkAuth() && this.user.role === 'seller' ? this.renderSeller() : this.navigateToPage('home');
                break;
            case 'login':
                this.renderLogin();
                break;
            case 'signup':
                this.renderSignup();
                break;
            case 'contact':
                this.renderContact();
                break;
            default:
                this.renderHome();
        }

        window.scrollTo(0, 0);
    }

    renderHome() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="hero">
                <h1>🍎 Fresh & Organic Fruits</h1>
                <p>Delivered fresh to your doorstep</p>
                <button class="btn btn-primary" onclick="app.navigateToPage('shop')">Shop Now</button>
            </div>
            <div class="container">
                <div class="grid-3">
                    <div class="card">
                        <h3>🚚 Fast Delivery</h3>
                        <p>Get your fruits within 24 hours</p>
                    </div>
                    <div class="card">
                        <h3>🌱 100% Organic</h3>
                        <p>Fresh from farms, no chemicals</p>
                    </div>
                    <div class="card">
                        <h3>💯 Quality Assured</h3>
                        <p>Every fruit is carefully selected</p>
                    </div>
                </div>
                <h2 class="mt-4">Featured Products</h2>
                <div id="featuredProducts" class="grid-4 mt-3"></div>
            </div>
        `;

        this.loadFeaturedProducts();
    }

    loadFeaturedProducts() {
        this.fetchAPI(`${this.API_URL}/products.php?limit=4`).then(data => {
            const container = document.getElementById('featuredProducts');
            if (data.data && data.data.length > 0) {
                container.innerHTML = data.data.map(product => this.createProductCard(product)).join('');
            } else {
                container.innerHTML = '<p class="text-muted">No products available</p>';
            }
        }).catch(() => {
            document.getElementById('featuredProducts').innerHTML = '<p class="text-muted">Unable to load products</p>';
        });
    }

    createProductCard(product) {
        return `
            <div class="product-card">
                <div class="product-image">${product.emoji_icon || '🍎'}</div>
                <div class="product-info">
                    <div class="product-name">${product.name}</div>
                    <div class="product-category">${product.category || 'Fruits'}</div>
                    <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
                    <div class="product-stock ${product.quantity_in_stock > 0 ? 'stock-available' : 'stock-unavailable'}">
                        ${product.quantity_in_stock > 0 ? `In Stock (${product.quantity_in_stock})` : 'Out of Stock'}
                    </div>
                    <div class="product-actions">
                        <button class="btn btn-primary btn-sm" onclick="app.addToCart(${product.id}, '${product.name}', ${product.price})" 
                            ${product.quantity_in_stock === 0 ? 'disabled' : ''}>Add to Cart</button>
                    </div>
                </div>
            </div>
        `;
    }

    renderShop() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container shop-page">
                <h1>Shop All Products</h1>
                <div class="shop-filters">
                    <div class="filter-group">
                        <label>Search</label>
                        <input type="text" id="searchInput" placeholder="Search fruits...">
                    </div>
                    <div class="filter-group">
                        <label>Category</label>
                        <select id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="Fruits">Fruits</option>
                            <option value="Vegetables">Vegetables</option>
                        </select>
                    </div>
                </div>
                <div id="productsContainer" class="products-grid"></div>
            </div>
        `;

        this.loadProducts();

        document.getElementById('searchInput').addEventListener('input', () => this.loadProducts());
        document.getElementById('categoryFilter').addEventListener('change', () => this.loadProducts());
    }

    loadProducts() {
        const search = document.getElementById('searchInput')?.value || '';
        const category = document.getElementById('categoryFilter')?.value || '';
        
        let url = `${this.API_URL}/products.php`;
        const params = new URLSearchParams();
        if (search) params.append('search', search);
        if (category) params.append('category', category);
        
        if (params.toString()) url += '?' + params.toString();

        this.fetchAPI(url).then(data => {
            const container = document.getElementById('productsContainer');
            if (data.data && data.data.length > 0) {
                container.innerHTML = data.data.map(product => this.createProductCard(product)).join('');
            } else {
                container.innerHTML = '<div class="no-products"><p>No products found</p></div>';
            }
        }).catch(() => {
            document.getElementById('productsContainer').innerHTML = '<p class="text-muted">Unable to load products</p>';
        });
    }

    renderCart() {
        const app = document.getElementById('app');
        
        if (this.cart.length === 0) {
            app.innerHTML = `
                <div class="container cart-page">
                    <h1>Shopping Cart</h1>
                    <div class="card cart-empty">
                        <p>Your cart is empty</p>
                        <button class="btn btn-primary" onclick="app.navigateToPage('shop')">Continue Shopping</button>
                    </div>
                </div>
            `;
            return;
        }

        const total = this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        app.innerHTML = `
            <div class="container cart-page">
                <h1>Shopping Cart</h1>
                <div class="cart-container">
                    <div class="cart-items">
                        ${this.cart.map((item, index) => `
                            <div class="cart-item">
                                <div class="cart-item-image">🍎</div>
                                <div class="cart-item-details">
                                    <div class="cart-item-name">${item.name}</div>
                                    <div class="cart-item-price">$${parseFloat(item.price).toFixed(2)}</div>
                                    <div class="cart-item-quantity">
                                        <button onclick="app.updateCartQuantity(${index}, -1)">−</button>
                                        <input type="number" value="${item.quantity}" readonly min="1">
                                        <button onclick="app.updateCartQuantity(${index}, 1)">+</button>
                                        <span style="margin-left: auto;">Subtotal: $${(item.price * item.quantity).toFixed(2)}</span>
                                    </div>
                                </div>
                                <button class="btn btn-danger btn-sm" onclick="app.removeFromCart(${index})">Remove</button>
                            </div>
                        `).join('')}
                    </div>
                    <div class="cart-summary">
                        <h3>Order Summary</h3>
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>$${total.toFixed(2)}</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping:</span>
                            <span>$5.00</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>$${(total + 5).toFixed(2)}</span>
                        </div>
                        <button class="btn btn-primary btn-block mt-3" onclick="app.navigateToPage('checkout')">Proceed to Checkout</button>
                    </div>
                </div>
            </div>
        `;
    }

    renderCheckout() {
        const app = document.getElementById('app');
        const total = this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) + 5;

        app.innerHTML = `
            <div class="container checkout-page">
                <h1>Checkout</h1>
                <form id="checkoutForm">
                    <div class="checkout-steps">
                        <div class="step active">
                            <div class="step-number">1</div>
                            <div class="step-title">Shipping</div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-title">Payment</div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-title">Review</div>
                        </div>
                    </div>

                    <div class="checkout-form">
                        <div class="form-section">
                            <h3>Shipping Address</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" name="firstName" required value="${this.user?.first_name || ''}">
                                </div>
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" name="lastName" required value="${this.user?.last_name || ''}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" name="address" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>City</label>
                                    <input type="text" name="city" required>
                                </div>
                                <div class="form-group">
                                    <label>Postal Code</label>
                                    <input type="text" name="postalCode" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>State</label>
                                    <input type="text" name="state" required>
                                </div>
                                <div class="form-group">
                                    <label>Country</label>
                                    <input type="text" name="country" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Payment Information</h3>
                            <div class="form-group">
                                <label>Payment Method</label>
                                <select name="paymentMethod" required>
                                    <option value="">Select a method</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="debit_card">Debit Card</option>
                                    <option value="paypal">PayPal</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Order Summary</h3>
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span>$${(total - 5).toFixed(2)}</span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span>$5.00</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span>$${total.toFixed(2)}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block mt-3">Complete Order</button>
                    </div>
                </form>
            </div>
        `;

        document.getElementById('checkoutForm').addEventListener('submit', (e) => this.submitOrder(e));
    }

    submitOrder(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        const orderData = {
            user_id: this.user?.id,
            shipping_address: `${formData.get('address')}, ${formData.get('city')}, ${formData.get('state')} ${formData.get('postalCode')}, ${formData.get('country')}`,
            payment_method: formData.get('paymentMethod'),
            items: this.cart
        };

        this.fetchAPI(`${this.API_URL}/orders.php`, 'POST', orderData).then(data => {
            if (data.success) {
                this.showNotification('Order placed successfully!', 'success');
                this.cart = [];
                localStorage.setItem('cart', JSON.stringify(this.cart));
                this.updateCartCount();
                setTimeout(() => this.navigateToPage('orders'), 2000);
            } else {
                this.showNotification(data.message || 'Failed to place order', 'error');
            }
        });
    }

    renderOrders() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container orders-page">
                <h1>My Orders</h1>
                <div id="ordersContainer"></div>
            </div>
        `;

        this.fetchAPI(`${this.API_URL}/orders.php?user_id=${this.user.id}`).then(data => {
            const container = document.getElementById('ordersContainer');
            if (data.data && data.data.length > 0) {
                container.innerHTML = data.data.map(order => `
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">Order #${order.order_number}</div>
                                <div class="text-muted">${new Date(order.created_at).toLocaleDateString()}</div>
                            </div>
                            <span class="order-status ${order.status}">${order.status.toUpperCase()}</span>
                        </div>
                        <div class="order-items">
                            ${order.items ? order.items.map(item => `
                                <div class="order-item">
                                    <span class="order-item-name">${item.product_name}</span>
                                    <span>${item.quantity} x $${parseFloat(item.product_price).toFixed(2)}</span>
                                </div>
                            `).join('') : ''}
                        </div>
                        <div class="order-footer">
                            <div class="order-total">$${parseFloat(order.total_amount).toFixed(2)}</div>
                        </div>
                    </div>
                `).join('');
            } else {
                container.innerHTML = '<p class="text-muted">No orders yet</p>';
            }
        });
    }

    renderProfile() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container profile-page">
                <div class="profile-header">
                    <div class="profile-avatar">👤</div>
                    <div class="profile-name">${this.user.first_name} ${this.user.last_name}</div>
                    <div class="profile-email">${this.user.email}</div>
                    <span class="profile-role">${this.user.role.toUpperCase()}</span>
                </div>

                <form id="profileForm" class="profile-form">
                    <h2>Edit Profile</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="firstName" value="${this.user.first_name}" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="lastName" value="${this.user.last_name}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="${this.user.email}" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="${this.user.phone || ''}">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" value="${this.user.address || ''}">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" value="${this.user.city || ''}">
                        </div>
                        <div class="form-group">
                            <label>State</label>
                            <input type="text" name="state" value="${this.user.state || ''}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" name="postalCode" value="${this.user.postal_code || ''}">
                        </div>
                        <div class="form-group">
                            <label>Country</label>
                            <input type="text" name="country" value="${this.user.country || ''}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
                </form>
            </div>
        `;

        document.getElementById('profileForm').addEventListener('submit', (e) => this.updateProfile(e));
    }

    updateProfile(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        const userData = {
            user_id: this.user.id,
            first_name: formData.get('firstName'),
            last_name: formData.get('lastName'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            address: formData.get('address'),
            city: formData.get('city'),
            state: formData.get('state'),
            postal_code: formData.get('postalCode'),
            country: formData.get('country')
        };

        this.fetchAPI(`${this.API_URL}/users.php`, 'POST', userData).then(data => {
            if (data.success) {
                this.user = { ...this.user, ...userData };
                localStorage.setItem('user', JSON.stringify(this.user));
                this.showNotification('Profile updated successfully!', 'success');
            } else {
                this.showNotification(data.message || 'Failed to update profile', 'error');
            }
        });
    }

    renderAdmin() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container admin-page">
                <h1>Admin Dashboard</h1>
                
                <div class="admin-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value" id="totalUsers">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Total Products</div>
                        <div class="stat-value" id="totalProducts">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value" id="totalOrders">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value" id="totalRevenue">$0</div>
                    </div>
                </div>

                <div class="admin-table-section">
                    <div class="table-controls">
                        <h3>Users</h3>
                    </div>
                    <table id="usersTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody"></tbody>
                    </table>
                </div>

                <div class="admin-table-section">
                    <div class="table-controls">
                        <h3>Recent Orders</h3>
                    </div>
                    <table id="ordersTable">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody"></tbody>
                    </table>
                </div>
            </div>
        `;

        this.loadAdminData();
    }

    loadAdminData() {
        this.fetchAPI(`${this.API_URL}/users.php?role=all`).then(data => {
            if (data.data) {
                document.getElementById('totalUsers').textContent = data.data.length;
                document.getElementById('usersTableBody').innerHTML = data.data.slice(0, 10).map(user => `
                    <tr>
                        <td>${user.first_name} ${user.last_name}</td>
                        <td>${user.email}</td>
                        <td><span class="badge">${user.role}</span></td>
                        <td>${user.is_blocked ? 'Blocked' : 'Active'}</td>
                        <td class="table-actions">
                            ${user.is_blocked ? 
                                `<button class="btn btn-sm btn-primary" onclick="app.unblockUser(${user.id})">Unblock</button>` :
                                `<button class="btn btn-sm btn-danger" onclick="app.blockUser(${user.id})">Block</button>`
                            }
                        </td>
                    </tr>
                `).join('');
            }
        });

        this.fetchAPI(`${this.API_URL}/orders.php?limit=10`).then(data => {
            if (data.data) {
                document.getElementById('totalOrders').textContent = data.data.length;
                let totalRevenue = 0;
                document.getElementById('ordersTableBody').innerHTML = data.data.map(order => {
                    totalRevenue += parseFloat(order.total_amount);
                    return `
                        <tr>
                            <td>${order.order_number}</td>
                            <td>${order.customer_name || 'Unknown'}</td>
                            <td>$${parseFloat(order.total_amount).toFixed(2)}</td>
                            <td><span class="order-status ${order.status}">${order.status}</span></td>
                            <td>${new Date(order.created_at).toLocaleDateString()}</td>
                        </tr>
                    `;
                }).join('');
                document.getElementById('totalRevenue').textContent = '$' + totalRevenue.toFixed(2);
            }
        });
    }

    renderSeller() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container seller-page">
                <h1>Seller Dashboard</h1>
                
                <div class="seller-nav-tabs">
                    <button class="seller-tab active" onclick="app.switchSellerTab('overview')">Overview</button>
                    <button class="seller-tab" onclick="app.switchSellerTab('products')">Products</button>
                    <button class="seller-tab" onclick="app.switchSellerTab('orders')">Orders</button>
                    <button class="seller-tab" onclick="app.switchSellerTab('analytics')">Analytics</button>
                </div>

                <div id="seller-overview" class="seller-content active">
                    <div class="admin-grid">
                        <div class="stat-card">
                            <div class="stat-label">Total Products</div>
                            <div class="stat-value" id="sellerProducts">0</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">Total Sales</div>
                            <div class="stat-value" id="sellerSales">0</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">Revenue</div>
                            <div class="stat-value" id="sellerRevenue">$0</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-label">Rating</div>
                            <div class="stat-value" id="sellerRating">0 ⭐</div>
                        </div>
                    </div>
                </div>

                <div id="seller-products" class="seller-content">
                    <div class="add-product-form">
                        <h3>Add New Product</h3>
                        <form id="addProductForm">
                            <div class="form-group">
                                <label>Product Name</label>
                                <input type="text" name="name" required>
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <input type="text" name="category">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" name="price" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label>Quantity</label>
                                    <input type="number" name="quantity" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Emoji Icon</label>
                                <input type="text" name="emoji" placeholder="e.g., 🍎" maxlength="2">
                            </div>
                            <button type="submit" class="btn btn-primary">Add Product</button>
                        </form>
                    </div>
                    <div id="sellerProductsList" class="mt-4"></div>
                </div>

                <div id="seller-orders" class="seller-content">
                    <table id="sellerOrdersTable">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="sellerOrdersTableBody"></tbody>
                    </table>
                </div>

                <div id="seller-analytics" class="seller-content">
                    <div class="card">
                        <h3>Sales Analytics</h3>
                        <p>Analytics dashboard will show here</p>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('addProductForm')?.addEventListener('submit', (e) => this.addProduct(e));
        this.loadSellerData();
    }

    switchSellerTab(tab) {
        document.querySelectorAll('.seller-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.seller-content').forEach(c => c.classList.remove('active'));
        
        event.target.classList.add('active');
        document.getElementById(`seller-${tab}`).classList.add('active');

        if (tab === 'orders') {
            this.loadSellerOrders();
        }
    }

    loadSellerData() {
        const sellerUserId = this.user.id;
        this.fetchAPI(`${this.API_URL}/products.php?seller_id=${sellerUserId}`).then(data => {
            if (data.data) {
                document.getElementById('sellerProducts').textContent = data.data.length;
                document.getElementById('sellerProductsList').innerHTML = data.data.map(product => `
                    <div class="card mb-2">
                        <div class="flex-between">
                            <div>
                                <strong>${product.name}</strong> <br>
                                Price: $${parseFloat(product.price).toFixed(2)} | Stock: ${product.quantity_in_stock}
                            </div>
                            <div class="flex-gap">
                                <button class="btn btn-sm btn-secondary" onclick="app.editProduct(${product.id})">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="app.deleteProduct(${product.id})">Delete</button>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
        });
    }

    loadSellerOrders() {
        this.fetchAPI(`${this.API_URL}/orders.php?seller_id=${this.user.id}`).then(data => {
            if (data.data) {
                document.getElementById('sellerOrdersTableBody').innerHTML = data.data.map(order => `
                    <tr>
                        <td>${order.order_number}</td>
                        <td>${order.customer_name || 'Unknown'}</td>
                        <td>${order.items_count || 1}</td>
                        <td>$${parseFloat(order.total_amount).toFixed(2)}</td>
                        <td><span class="order-status ${order.status}">${order.status}</span></td>
                        <td>
                            <select onchange="app.updateOrderStatus(${order.id}, this.value)">
                                <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                                <option value="confirmed" ${order.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                                <option value="shipped" ${order.status === 'shipped' ? 'selected' : ''}>Shipped</option>
                                <option value="delivered" ${order.status === 'delivered' ? 'selected' : ''}>Delivered</option>
                            </select>
                        </td>
                    </tr>
                `).join('');
            }
        });
    }

    addProduct(e) {
        e.preventDefault();
        const formData = new FormData(e.target);

        const productData = {
            seller_id: this.user.id,
            name: formData.get('name'),
            category: formData.get('category'),
            price: formData.get('price'),
            quantity_in_stock: formData.get('quantity'),
            description: formData.get('description'),
            emoji_icon: formData.get('emoji') || '🍎'
        };

        this.fetchAPI(`${this.API_URL}/products.php`, 'POST', productData).then(data => {
            if (data.success) {
                this.showNotification('Product added successfully!', 'success');
                e.target.reset();
                this.loadSellerData();
            } else {
                this.showNotification(data.message || 'Failed to add product', 'error');
            }
        });
    }

    renderLogin() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="auth-page">
                <div class="auth-visual show">
                    <h2>Welcome Back</h2>
                    <p>Fresh fruits delivered fresh from farm to your table</p>
                </div>
                <form id="loginForm" class="auth-form">
                    <h2>Login</h2>
                    <p class="subtitle">Sign in to your account</p>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="form-group">
                        <label>Login As</label>
                        <select name="role" required>
                            <option value="customer">Customer</option>
                            <option value="seller">Seller</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                    
                    <div class="form-link">
                        Don't have an account? <a href="#" onclick="app.navigateToPage('signup')">Sign up</a>
                    </div>
                </form>
            </div>
        `;

        document.getElementById('loginForm').addEventListener('submit', (e) => this.login(e));
    }

    login(e) {
        e.preventDefault();
        const formData = new FormData(e.target);

        const loginData = {
            email: formData.get('email'),
            password: formData.get('password'),
            role: formData.get('role')
        };

        this.fetchAPI(`${this.API_URL}/auth.php?action=login`, 'POST', loginData).then(data => {
            if (data.success && data.user) {
                this.user = data.user;
                localStorage.setItem('user', JSON.stringify(this.user));
                this.updateNavbar();
                this.showNotification('Login successful!', 'success');
                setTimeout(() => this.navigateToPage('home'), 1500);
            } else {
                this.showNotification(data.message || 'Login failed', 'error');
            }
        });
    }

    renderSignup() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="auth-page">
                <div class="auth-visual show">
                    <h2>Join Us</h2>
                    <p>Get fresh, organic fruits delivered to your door</p>
                </div>
                <form id="signupForm" class="auth-form">
                    <h2>Create Account</h2>
                    <p class="subtitle">Sign up to get started</p>
                    
                    <div class="role-selector">
                        <button type="button" class="role-btn active" data-role="customer" onclick="this.parentElement.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active')); this.classList.add('active'); document.querySelector('input[name=role]').value='customer';">Customer</button>
                        <button type="button" class="role-btn" data-role="seller" onclick="this.parentElement.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active')); this.classList.add('active'); document.querySelector('input[name=role]').value='seller';">Seller</button>
                    </div>
                    <input type="hidden" name="role" value="customer">

                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="firstName" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="lastName" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="At least 8 characters" required minlength="8">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirmPassword" required minlength="8">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                    
                    <div class="form-link">
                        Already have an account? <a href="#" onclick="app.navigateToPage('login')">Login</a>
                    </div>
                </form>
            </div>
        `;

        document.getElementById('signupForm').addEventListener('submit', (e) => this.signup(e));
    }

    signup(e) {
        e.preventDefault();
        const formData = new FormData(e.target);

        if (formData.get('password') !== formData.get('confirmPassword')) {
            this.showNotification('Passwords do not match', 'error');
            return;
        }

        const signupData = {
            first_name: formData.get('firstName'),
            last_name: formData.get('lastName'),
            email: formData.get('email'),
            password: formData.get('password'),
            role: formData.get('role'),
            phone: formData.get('phone')
        };

        this.fetchAPI(`${this.API_URL}/auth.php?action=signup`, 'POST', signupData).then(data => {
            if (data.success) {
                this.showNotification('Account created successfully! Please login.', 'success');
                setTimeout(() => this.navigateToPage('login'), 1500);
            } else {
                this.showNotification(data.message || 'Signup failed', 'error');
            }
        });
    }

    renderContact() {
        const app = document.getElementById('app');
        app.innerHTML = `
            <div class="container">
                <h1>Contact Us</h1>
                <div class="grid-2">
                    <div class="card">
                        <h3>Get In Touch</h3>
                        <form id="contactForm">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label>Message</label>
                                <textarea name="message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                    <div class="card">
                        <h3>Contact Information</h3>
                        <div class="mt-3">
                            <strong>Email</strong>
                            <p>info@fruitshop.com</p>
                        </div>
                        <div class="mt-3">
                            <strong>Phone</strong>
                            <p>1-800-FRUITS (1-800-378-8487)</p>
                        </div>
                        <div class="mt-3">
                            <strong>Address</strong>
                            <p>123 Farm Road<br>Fresh Valley, CA 12345<br>USA</p>
                        </div>
                        <div class="mt-3">
                            <strong>Hours</strong>
                            <p>Monday - Friday: 9AM - 6PM<br>Saturday: 10AM - 4PM<br>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('contactForm').addEventListener('submit', (e) => this.submitContact(e));
    }

    submitContact(e) {
        e.preventDefault();
        // In a real application, this would send to a backend
        this.showNotification('Message sent successfully! We\'ll get back to you soon.', 'success');
        e.target.reset();
    }

    updateNavbar() {
        const adminLink = document.getElementById('adminLink');
        const sellerLink = document.getElementById('sellerLink');
        const loginLink = document.getElementById('loginLink');
        const logoutBtn = document.getElementById('logoutBtn');
        const userMenu = document.getElementById('userMenu');

        if (this.user) {
            if (adminLink) adminLink.style.display = this.user.role === 'admin' ? 'block' : 'none';
            if (sellerLink) sellerLink.style.display = this.user.role === 'seller' ? 'block' : 'none';
            if (loginLink) loginLink.style.display = 'none';
            if (logoutBtn) logoutBtn.style.display = 'block';
            if (userMenu) {
                const userNameSpan = userMenu.querySelector('a:first-child');
                if (userNameSpan) {
                    userNameSpan.innerHTML = `👤 ${this.user.first_name}`;
                }
            }
        } else {
            if (adminLink) adminLink.style.display = 'none';
            if (sellerLink) sellerLink.style.display = 'none';
            if (loginLink) loginLink.style.display = 'block';
            if (logoutBtn) logoutBtn.style.display = 'none';
        }
    }

    addToCart(productId, name, price) {
        const existingItem = this.cart.find(item => item.id === productId);
        
        if (existingItem) {
            existingItem.quantity++;
        } else {
            this.cart.push({
                id: productId,
                name: name,
                price: price,
                quantity: 1
            });
        }

        localStorage.setItem('cart', JSON.stringify(this.cart));
        this.updateCartCount();
        this.showNotification(`${name} added to cart!`, 'success');
    }

    removeFromCart(index) {
        this.cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(this.cart));
        this.updateCartCount();
        this.renderCart();
    }

    updateCartQuantity(index, change) {
        this.cart[index].quantity += change;
        if (this.cart[index].quantity < 1) {
            this.removeFromCart(index);
        } else {
            localStorage.setItem('cart', JSON.stringify(this.cart));
            this.updateCartCount();
            this.renderCart();
        }
    }

    updateCartCount() {
        const count = this.cart.reduce((sum, item) => sum + item.quantity, 0);
        document.getElementById('cartCount').textContent = count;
    }

    logout() {
        this.user = null;
        localStorage.removeItem('user');
        this.updateNavbar();
        this.showNotification('Logged out successfully', 'success');
        this.navigateToPage('home');
    }

    checkAuth() {
        return !!this.user;
    }

    fetchAPI(url, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        return fetch(url, options)
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';
                const text = await response.text();

                // If server returned JSON, parse and return it.
                if (contentType.includes('application/json')) {
                    try {
                        return JSON.parse(text);
                    } catch (err) {
                        console.error('API Error: invalid JSON response', text);
                        return { success: false, message: 'Invalid JSON from server', raw: text };
                    }
                }

                // Non-JSON (likely HTML error page) — log it for debugging and return structured error
                console.error('API Error: expected JSON but received:', text);
                return { success: false, message: 'Server returned non-JSON response', raw: text };
            })
            .catch(error => {
                console.error('API Error:', error);
                return { success: false, message: 'Network error' };
            });
    }

    showNotification(message, type = 'info') {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.className = `notification show ${type}`;
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000);
    }

    blockUser(userId) {
        this.updateUserStatus(userId, true);
    }

    unblockUser(userId) {
        this.updateUserStatus(userId, false);
    }

    updateUserStatus(userId, isBlocked) {
        this.fetchAPI(`${this.API_URL}/users.php`, 'POST', {
            user_id: userId,
            is_blocked: isBlocked
        }).then(data => {
            if (data.success) {
                this.showNotification(isBlocked ? 'User blocked' : 'User unblocked', 'success');
                this.loadAdminData();
            }
        });
    }

    deleteProduct(productId) {
        if (confirm('Are you sure you want to delete this product?')) {
            this.fetchAPI(`${this.API_URL}/products.php`, 'DELETE', {
                product_id: productId
            }).then(data => {
                if (data.success) {
                    this.showNotification('Product deleted', 'success');
                    this.loadSellerData();
                }
            });
        }
    }

    updateOrderStatus(orderId, status) {
        this.fetchAPI(`${this.API_URL}/orders.php`, 'PUT', {
            order_id: orderId,
            status: status
        }).then(data => {
            if (data.success) {
                this.showNotification('Order status updated', 'success');
            }
        });
    }
}

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.app = new FruitShopApp();
});
