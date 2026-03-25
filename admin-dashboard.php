<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — FruitShop</title>
<link rel="stylesheet" href="style.css">
<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary: #2D5F4F;
  --primary-light: #4A8F7D;
  --primary-dark: #1F3F33;
  --accent: #F4A845;
  --bg-light: #FAFAFA;
  --bg-white: #FFFFFF;
  --text-dark: #1A1A1A;
  --text-muted: #666666;
  --border: #E8E8E8;
  --success: #10B981;
  --danger: #EF4444;
  --warning: #F97316;
  --r: 16px;
  --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
  --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
  --shadow-lg: 0 16px 48px rgba(0, 0, 0, 0.16);
}

body {
  background: var(--bg-light);
  color: var(--text-dark);
  font-family: 'DM Sans', sans-serif;
}

/* ── ADMIN LAYOUT ── */
.admin-container {
  display: grid;
  grid-template-columns: 280px 1fr;
  min-height: 100vh;
}

/* ── ADMIN SIDEBAR ── */
.admin-sidebar {
  background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
  color: white;
  padding: 2rem 1.5rem;
  position: fixed;
  width: 280px;
  height: 100vh;
  overflow-y: auto;
  box-shadow: var(--shadow-lg);
  z-index: 100;
}

.admin-sidebar-header {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 2.5rem;
  font-size: 1.4rem;
  font-weight: 700;
  letter-spacing: -0.02em;
}

.admin-nav {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.admin-nav li {
  border-radius: 12px;
  overflow: hidden;
}

.admin-nav a {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem 1.25rem;
  color: rgba(255, 255, 255, 0.75);
  text-decoration: none;
  transition: all 0.3s ease;
  font-weight: 500;
}

.admin-nav a:hover,
.admin-nav a.active {
  background: rgba(255, 255, 255, 0.15);
  color: white;
  font-weight: 600;
}

.admin-nav-icon {
  font-size: 1.2rem;
}

.admin-sidebar-footer {
  position: absolute;
  bottom: 2rem;
  left: 1.5rem;
  right: 1.5rem;
}

.btn-logout-admin {
  width: 100%;
  padding: 0.85rem;
  background: rgba(255, 255, 255, 0.1);
  color: white;
  border: 1.5px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
  font-size: 0.95rem;
}

.btn-logout-admin:hover {
  background: rgba(255, 255, 255, 0.2);
  border-color: rgba(255, 255, 255, 0.3);
}

/* ── MAIN CONTENT ── */
.admin-main {
  margin-left: 280px;
  padding: 2rem;
}

/* ── HEADER ── */
.admin-header {
  background: white;
  padding: 2rem;
  border-radius: var(--r);
  box-shadow: var(--shadow-sm);
  margin-bottom: 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.admin-title h1 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.admin-title p {
  color: var(--text-muted);
  font-size: 0.95rem;
}

.admin-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: white;
  padding: 1.5rem;
  border-radius: var(--r);
  box-shadow: var(--shadow-sm);
  display: flex;
  align-items: center;
  gap: 1rem;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-md);
}

.stat-icon {
  font-size: 2.5rem;
  min-width: 60px;
  text-align: center;
}

.stat-content h3 {
  font-size: 0.9rem;
  color: var(--text-muted);
  font-weight: 600;
  margin-bottom: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.stat-value {
  font-size: 1.75rem;
  font-weight: 700;
  color: var(--primary);
}

/* ── TABS ── */
.admin-tabs {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
  background: white;
  padding: 1rem;
  border-radius: var(--r);
  box-shadow: var(--shadow-sm);
}

.tab-btn {
  padding: 0.75rem 1.5rem;
  background: var(--bg-light);
  border: 2px solid transparent;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
  color: var(--text-muted);
}

.tab-btn:hover {
  background: rgba(45, 95, 79, 0.08);
  color: var(--primary);
}

.tab-btn.active {
  background: var(--primary);
  color: white;
  border-color: var(--primary);
}

/* ── CONTENT SECTIONS ── */
.tab-content {
  display: none;
}

.tab-content.active {
  display: block;
}

/* ── TABLES ── */
.admin-table-container {
  background: white;
  border-radius: var(--r);
  box-shadow: var(--shadow-sm);
  overflow: hidden;
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
}

.admin-table thead {
  background: var(--bg-light);
  border-bottom: 2px solid var(--border);
}

.admin-table th {
  padding: 1.25rem;
  text-align: left;
  font-weight: 600;
  color: var(--text-dark);
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.admin-table td {
  padding: 1.25rem;
  border-bottom: 1px solid var(--border);
  font-size: 0.95rem;
}

.admin-table tbody tr:hover {
  background: rgba(45, 95, 79, 0.02);
}

.badge {
  display: inline-block;
  padding: 0.4rem 0.8rem;
  border-radius: 6px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: capitalize;
}

.badge-admin {
  background: rgba(45, 95, 79, 0.15);
  color: var(--primary);
}

.badge-seller {
  background: rgba(244, 168, 69, 0.15);
  color: #D97706;
}

.badge-customer {
  background: rgba(16, 185, 129, 0.15);
  color: #047857;
}

.badge-active {
  background: rgba(16, 185, 129, 0.15);
  color: #047857;
}

.badge-inactive {
  background: rgba(239, 68, 68, 0.15);
  color: #7F1D1D;
}

/* ── ACTION BUTTONS ── */
.action-buttons {
  display: flex;
  gap: 0.5rem;
}

.action-btn {
  padding: 0.5rem 0.75rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.2s ease;
}

.action-btn-view {
  background: rgba(59, 130, 246, 0.1);
  color: #1F51B8;
}

.action-btn-view:hover {
  background: rgba(59, 130, 246, 0.2);
}

.action-btn-block {
  background: rgba(239, 68, 68, 0.1);
  color: #7F1D1D;
}

.action-btn-block:hover {
  background: rgba(239, 68, 68, 0.2);
}

.action-btn-unblock {
  background: rgba(16, 185, 129, 0.1);
  color: #047857;
}

.action-btn-unblock:hover {
  background: rgba(16, 185, 129, 0.2);
}

/* ── ALERTS ── */
.admin-alert {
  padding: 1rem 1.5rem;
  border-radius: 8px;
  margin-bottom: 1.5rem;
  display: none;
  border-left: 4px solid;
}

.admin-alert.show {
  display: block;
}

.admin-alert-success {
  background: rgba(16, 185, 129, 0.1);
  color: #065F46;
  border-color: var(--success);
}

.admin-alert-error {
  background: rgba(239, 68, 68, 0.1);
  color: #7F1D1D;
  border-color: var(--danger);
}

.admin-alert-warning {
  background: rgba(249, 115, 22, 0.1);
  color: #92400E;
  border-color: var(--warning);
}

/* ── EMPTY STATE ── */
.empty-state-admin {
  text-align: center;
  padding: 3rem 2rem;
  background: white;
  border-radius: var(--r);
  box-shadow: var(--shadow-sm);
}

.empty-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.empty-title {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.empty-description {
  color: var(--text-muted);
}

/* ── MODAL ── */
.admin-modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: 2000;
  align-items: center;
  justify-content: center;
}

.admin-modal.show {
  display: flex;
}

.admin-modal-content {
  background: white;
  border-radius: var(--r);
  padding: 2rem;
  max-width: 500px;
  width: 90%;
  box-shadow: var(--shadow-lg);
}

.admin-modal-header {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.close-admin-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: var(--text-muted);
}

.admin-form-group {
  margin-bottom: 1.5rem;
}

.admin-form-group label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: var(--text-dark);
}

.admin-form-group input,
.admin-form-group select,
.admin-form-group textarea {
  width: 100%;
  padding: 0.85rem;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.admin-form-group input:focus,
.admin-form-group select:focus,
.admin-form-group textarea:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(45, 95, 79, 0.02);
  box-shadow: 0 0 0 4px rgba(45, 95, 79, 0.08);
}

.modal-actions {
  display: flex;
  gap: 1rem;
  margin-top: 2rem;
}

.btn-admin-cancel {
  flex: 1;
  padding: 0.85rem;
  background: var(--border);
  border: none;
  border-radius: 8px;
  color: var(--text-dark);
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-admin-cancel:hover {
  background: #D1D5DB;
}

.btn-admin-confirm {
  flex: 1;
  padding: 0.85rem;
  background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-admin-confirm:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
  .admin-container {
    grid-template-columns: 1fr;
  }

  .admin-sidebar {
    position: fixed;
    left: -280px;
    transition: left 0.3s ease;
    z-index: 1000;
  }

  .admin-sidebar.open {
    left: 0;
  }

  .admin-main {
    margin-left: 0;
  }
}

@media (max-width: 768px) {
  .admin-sidebar {
    width: 100%;
    height: auto;
    position: relative;
    padding: 1rem;
    display: flex;
    flex-direction: column;
  }

  .admin-main {
    padding: 1rem;
  }

  .admin-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }

  .admin-stats {
    grid-template-columns: 1fr;
  }

  .admin-table {
    font-size: 0.85rem;
  }

  .admin-table th,
  .admin-table td {
    padding: 0.75rem;
  }

  .action-buttons {
    flex-wrap: wrap;
  }
}

@media (max-width: 480px) {
  .admin-title h1 {
    font-size: 1.5rem;
  }

  .admin-tabs {
    flex-direction: column;
  }

  .tab-btn {
    width: 100%;
    text-align: left;
  }
}
</style>
</head>

<body>

<div class="admin-container">

  <!-- ADMIN SIDEBAR -->
  <div class="admin-sidebar">
    <div class="admin-sidebar-header">
      👑 Admin Panel
    </div>
    
    <ul class="admin-nav">
      <li><a href="#" class="nav-link active" onclick="switchTab('dashboard')"><span class="admin-nav-icon">📊</span> Dashboard</a></li>
      <li><a href="#" class="nav-link" onclick="switchTab('users')"><span class="admin-nav-icon">👥</span> Users</a></li>
      <li><a href="#" class="nav-link" onclick="switchTab('products')"><span class="admin-nav-icon">📦</span> All Products</a></li>
      <li><a href="#" class="nav-link" onclick="switchTab('orders')"><span class="admin-nav-icon">📋</span> Orders</a></li>
      <li><a href="#" class="nav-link" onclick="switchTab('activity')"><span class="admin-nav-icon">⚡</span> Activity Log</a></li>
      <li><a href="index.php"><span class="admin-nav-icon">🏠</span> Back to Shop</a></li>
    </ul>

    <div class="admin-sidebar-footer">
      <button class="btn-logout-admin" onclick="logoutAdmin()">Logout</button>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="admin-main">

    <!-- ALERTS -->
    <div id="successAlert" class="admin-alert admin-alert-success"></div>
    <div id="errorAlert" class="admin-alert admin-alert-error"></div>

    <!-- DASHBOARD TAB -->
    <div id="dashboard" class="tab-content active">
      <div class="admin-header">
        <div class="admin-title">
          <h1>Dashboard</h1>
          <p>Platform overview and statistics</p>
        </div>
      </div>

      <div class="admin-stats">
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <div class="stat-content">
            <h3>Total Users</h3>
            <div class="stat-value" id="statUsers">0</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🏪</div>
          <div class="stat-content">
            <h3>Sellers</h3>
            <div class="stat-value" id="statSellers">0</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📦</div>
          <div class="stat-content">
            <h3>Total Products</h3>
            <div class="stat-value" id="statProducts">0</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📋</div>
          <div class="stat-content">
            <h3>Orders</h3>
            <div class="stat-value" id="statOrders">0</div>
          </div>
        </div>
      </div>
    </div>

    <!-- USERS TAB -->
    <div id="users" class="tab-content">
      <div class="admin-header">
        <div class="admin-title">
          <h1>Manage Users</h1>
          <p>View and manage all platform users</p>
        </div>
      </div>

      <div class="admin-table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Joined</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="usersTableBody">
            <tr>
              <td colspan="6" class="empty-state-admin">
                <div class="empty-icon">👥</div>
                <div class="empty-title">No Users</div>
                <div class="empty-description">No users registered yet.</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- PRODUCTS TAB -->
    <div id="products" class="tab-content">
      <div class="admin-header">
        <div class="admin-title">
          <h1>All Products</h1>
          <p>View products from all sellers</p>
        </div>
      </div>

      <div class="admin-table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Seller</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Added</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="productsTableBody">
            <tr>
              <td colspan="6" class="empty-state-admin">
                <div class="empty-icon">📦</div>
                <div class="empty-title">No Products</div>
                <div class="empty-description">No products available yet.</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ORDERS TAB -->
    <div id="orders" class="tab-content">
      <div class="admin-header">
        <div class="admin-title">
          <h1>Orders</h1>
          <p>Track all customer orders</p>
        </div>
      </div>

      <div class="admin-table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Total</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="ordersTableBody">
            <tr>
              <td colspan="7" class="empty-state-admin">
                <div class="empty-icon">📋</div>
                <div class="empty-title">No Orders</div>
                <div class="empty-description">No orders placed yet.</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ACTIVITY LOG TAB -->
    <div id="activity" class="tab-content">
      <div class="admin-header">
        <div class="admin-title">
          <h1>Activity Log</h1>
          <p>Platform activity history</p>
        </div>
      </div>

      <div class="admin-table-container">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Activity</th>
              <th>User</th>
              <th>Type</th>
              <th>Timestamp</th>
            </tr>
          </thead>
          <tbody id="activityTableBody">
            <tr>
              <td colspan="4" class="empty-state-admin">
                <div class="empty-icon">⚡</div>
                <div class="empty-title">No Activity</div>
                <div class="empty-description">Activity log is empty.</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>

</div>

<!-- USER DETAILS MODAL -->
<div id="userModal" class="admin-modal">
  <div class="admin-modal-content">
    <div class="admin-modal-header">
      <span>User Details</span>
      <button class="close-admin-btn" onclick="closeUserModal()">&times;</button>
    </div>

    <div id="userDetails" style="margin-bottom: 1.5rem;">
      <!-- User details will be populated here -->
    </div>

    <div class="admin-form-group">
      <label for="userRoleSelect">Change Role</label>
      <select id="userRoleSelect">
        <option value="">Select Role</option>
        <option value="customer">Customer</option>
        <option value="seller">Seller</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <div class="modal-actions">
      <button class="btn-admin-cancel" onclick="closeUserModal()">Close</button>
      <button class="btn-admin-confirm" onclick="updateUserRole()">Update Role</button>
    </div>
  </div>
</div>

<script>
let currentEditingUserId = null;

// Check if user is admin
document.addEventListener('DOMContentLoaded', function() {
  const currentUser = JSON.parse(localStorage.getItem('fs_current') || 'null');
  const userRole = localStorage.getItem('fs_userRole');

  if (!currentUser || userRole !== 'admin') {
    alert('You are not authorized to access this page.');
    window.location.href = 'index.php';
    return;
  }

  loadDashboard();
  loadAllData();
});

// Load dashboard statistics
function loadDashboard() {
  const users = JSON.parse(localStorage.getItem('fs_users') || '[]');
  const allProducts = JSON.parse(localStorage.getItem('fs_seller_products') || '{}');
  const orders = JSON.parse(localStorage.getItem('fs_orders') || '[]');

  let totalProducts = 0;
  let sellerCount = 0;

  Object.values(allProducts).forEach(sellerProds => {
    totalProducts += sellerProds.length;
  });

  sellerCount = users.filter(u => u.role === 'seller').length;

  document.getElementById('statUsers').textContent = users.length;
  document.getElementById('statSellers').textContent = sellerCount;
  document.getElementById('statProducts').textContent = totalProducts;
  document.getElementById('statOrders').textContent = orders.length;
}

// Load all data into tables
function loadAllData() {
  loadUsersTable();
  loadProductsTable();
  loadOrdersTable();
  loadActivityLog();
}

// Load users table
function loadUsersTable() {
  const users = JSON.parse(localStorage.getItem('fs_users') || '[]');
  const tbody = document.getElementById('usersTableBody');

  if (users.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
          No users registered yet.
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = users.map(user => {
    const date = new Date(user.created).toLocaleDateString();
    const roleColor = user.role === 'admin' ? 'badge-admin' : user.role === 'seller' ? 'badge-seller' : 'badge-customer';

    return `
      <tr>
        <td><strong>${user.firstName} ${user.lastName}</strong></td>
        <td>${user.email}</td>
        <td><span class="badge ${roleColor}">${user.role}</span></td>
        <td><span class="badge ${user.blocked ? 'badge-inactive' : 'badge-active'}">${user.blocked ? 'Blocked' : 'Active'}</span></td>
        <td>${date}</td>
        <td>
          <div class="action-buttons">
            <button class="action-btn action-btn-view" onclick="viewUserDetails('${user.email}')">View</button>
            ${user.role !== 'admin' ? `
              <button class="action-btn ${user.blocked ? 'action-btn-unblock' : 'action-btn-block'}" onclick="toggleUserBlock('${user.email}')">
                ${user.blocked ? 'Unblock' : 'Block'}
              </button>
            ` : ''}
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

// Load all products table
function loadProductsTable() {
  const allProducts = JSON.parse(localStorage.getItem('fs_seller_products') || '{}');
  const users = JSON.parse(localStorage.getItem('fs_users') || '[]');
  const tbody = document.getElementById('productsTableBody');

  let allProds = [];
  Object.entries(allProducts).forEach(([sellerEmail, products]) => {
    const seller = users.find(u => u.email === sellerEmail);
    products.forEach(p => {
      allProds.push({ ...p, sellerEmail, sellerName: seller ? seller.firstName + ' ' + seller.lastName : sellerEmail });
    });
  });

  if (allProds.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-muted);">
          No products available yet.
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = allProds.map(product => {
    const date = new Date(product.created).toLocaleDateString();

    return `
      <tr>
        <td><strong>${product.emoji} ${product.name}</strong></td>
        <td>${product.sellerName}</td>
        <td>$${product.price.toFixed(2)}</td>
        <td>${product.quantity} units</td>
        <td>${date}</td>
        <td>
          <div class="action-buttons">
            <button class="action-btn action-btn-view" onclick="alert('Product: ${product.name}\\nPrice: $${product.price}\\nStock: ${product.quantity} units')">View</button>
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

// Load orders table
function loadOrdersTable() {
  const orders = JSON.parse(localStorage.getItem('fs_orders') || '[]');
  const tbody = document.getElementById('ordersTableBody');

  if (orders.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
          No orders placed yet.
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = orders.map(order => {
    const date = new Date(order.created).toLocaleDateString();
    const itemCount = order.items ? order.items.length : 0;

    return `
      <tr>
        <td><strong>#${order.id}</strong></td>
        <td>${order.customerName}</td>
        <td>${itemCount} item(s)</td>
        <td>$${order.total ? order.total.toFixed(2) : '0.00'}</td>
        <td><span class="badge badge-active">${order.status || 'Pending'}</span></td>
        <td>${date}</td>
        <td>
          <div class="action-buttons">
            <button class="action-btn action-btn-view" onclick="alert('Order Details:\\nCustomer: ${order.customerName}\\nTotal: $${order.total}\\nStatus: ${order.status}')">View</button>
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

// Load activity log
function loadActivityLog() {
  const activities = JSON.parse(localStorage.getItem('fs_activities') || '[]');
  const tbody = document.getElementById('activityTableBody');

  if (activities.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-muted);">
          Activity log is empty.
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = activities.reverse().map(activity => {
    const date = new Date(activity.timestamp).toLocaleString();

    return `
      <tr>
        <td>${activity.action}</td>
        <td>${activity.user}</td>
        <td><span class="badge badge-admin">${activity.type}</span></td>
        <td>${date}</td>
      </tr>
    `;
  }).join('');
}

// Switch tabs
function switchTab(tabName) {
  // Hide all tabs
  document.querySelectorAll('.tab-content').forEach(tab => {
    tab.classList.remove('active');
  });

  // Hide all nav links active state
  document.querySelectorAll('.nav-link').forEach(link => {
    link.classList.remove('active');
  });

  // Show selected tab
  const tab = document.getElementById(tabName);
  if (tab) {
    tab.classList.add('active');
  }

  // Mark nav link as active
  event.target.closest('a').classList.add('active');
}

// View user details
function viewUserDetails(email) {
  const users = JSON.parse(localStorage.getItem('fs_users') || '[]');
  const user = users.find(u => u.email === email);

  if (!user) return;

  currentEditingUserId = email;

  const userDetailsDiv = document.getElementById('userDetails');
  const date = new Date(user.created).toLocaleDateString();

  userDetailsDiv.innerHTML = `
    <div style="background: var(--bg-light); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
      <p><strong>Name:</strong> ${user.firstName} ${user.lastName}</p>
      <p><strong>Email:</strong> ${user.email}</p>
      <p><strong>Current Role:</strong> <span class="badge ${user.role === 'admin' ? 'badge-admin' : user.role === 'seller' ? 'badge-seller' : 'badge-customer'}">${user.role}</span></p>
      <p><strong>Status:</strong> <span class="badge ${user.blocked ? 'badge-inactive' : 'badge-active'}">${user.blocked ? 'Blocked' : 'Active'}</span></p>
      <p><strong>Member Since:</strong> ${date}</p>
    </div>
  `;

  document.getElementById('userRoleSelect').value = user.role;
  document.getElementById('userModal').classList.add('show');
}

// Update user role
function updateUserRole() {
  if (!currentEditingUserId) return;

  const newRole = document.getElementById('userRoleSelect').value;

  if (!newRole) {
    alert('Please select a role.');
    return;
  }

  const users = JSON.parse(localStorage.getItem('fs_users') || '[]');
  const userIndex = users.findIndex(u => u.email === currentEditingUserId);

  if (userIndex !== -1) {
    const oldRole = users[userIndex].role;
    users[userIndex].role = newRole;
    localStorage.setItem('fs_users', JSON.stringify(users));

    logActivity(`Changed user ${currentEditingUserId} role from ${oldRole} to ${newRole}`, 'role-change');
    showSuccessAlert(`User role updated to ${newRole}`);
    closeUserModal();
    loadUsersTable();
    loadDashboard();
  }
}

// Toggle user block
function toggleUserBlock(email) {
  const users = JSON.parse(localStorage.getItem('fs_users') || '[]');
  const userIndex = users.findIndex(u => u.email === email);

  if (userIndex !== -1) {
    const wasBlocked = users[userIndex].blocked;
    users[userIndex].blocked = !wasBlocked;
    localStorage.setItem('fs_users', JSON.stringify(users));

    const action = users[userIndex].blocked ? 'Blocked' : 'Unblocked';
    logActivity(`${action} user ${email}`, 'user-block');
    showSuccessAlert(`User ${action.toLowerCase()}`);
    loadUsersTable();
  }
}

// Close user modal
function closeUserModal() {
  document.getElementById('userModal').classList.remove('show');
  currentEditingUserId = null;
}

// Log activity
function logActivity(action, type) {
  const activities = JSON.parse(localStorage.getItem('fs_activities') || '[]');
  const currentUser = JSON.parse(localStorage.getItem('fs_current'));

  activities.push({
    action: action,
    user: currentUser.firstName + ' ' + currentUser.lastName,
    type: type,
    timestamp: new Date().toISOString()
  });

  localStorage.setItem('fs_activities', JSON.stringify(activities));
}

// Show success alert
function showSuccessAlert(message) {
  const alert = document.getElementById('successAlert');
  alert.textContent = message;
  alert.classList.add('show');
  setTimeout(() => alert.classList.remove('show'), 3000);
}

// Show error alert
function showErrorAlert(message) {
  const alert = document.getElementById('errorAlert');
  alert.textContent = message;
  alert.classList.add('show');
  setTimeout(() => alert.classList.remove('show'), 3000);
}

// Logout
function logoutAdmin() {
  localStorage.removeItem('fs_current');
  localStorage.removeItem('fs_userRole');
  window.location.href = 'index.php';
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
  const modal = document.getElementById('userModal');
  if (e.target === modal) {
    closeUserModal();
  }
});
</script>

</body>
</html>
