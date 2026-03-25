<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seller Dashboard — FruitShop</title>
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
  --accent: #F4A845;
  --bg-light: #FAFAFA;
  --bg-white: #FFFFFF;
  --text-dark: #1A1A1A;
  --text-muted: #666666;
  --border: #E8E8E8;
  --success: #10B981;
  --danger: #EF4444;
  --r: 16px;
  --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
  --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
}

body {
  background: var(--bg-light);
  color: var(--text-dark);
  font-family: 'DM Sans', sans-serif;
}

/* ── DASHBOARD LAYOUT ── */
.dashboard-container {
  display: grid;
  grid-template-columns: 250px 1fr;
  min-height: 100vh;
}

/* ── SIDEBAR ── */
.sidebar {
  background: var(--primary);
  color: white;
  padding: 2rem 1rem;
  position: fixed;
  width: 250px;
  height: 100vh;
  overflow-y: auto;
  box-shadow: var(--shadow-md);
}

.sidebar-header {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 2rem;
  font-size: 1.4rem;
  font-weight: 700;
}

.sidebar-menu {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.sidebar-menu li {
  border-radius: 8px;
  overflow: hidden;
}

.sidebar-menu a {
  display: block;
  padding: 1rem;
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  transition: all 0.3s ease;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
  background: rgba(255, 255, 255, 0.15);
  color: white;
}

.sidebar-footer {
  position: absolute;
  bottom: 2rem;
  left: 1rem;
  right: 1rem;
}

.btn-logout {
  width: 100%;
  padding: 0.75rem;
  background: rgba(255, 255, 255, 0.1);
  color: white;
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-logout:hover {
  background: rgba(255, 255, 255, 0.2);
}

/* ── MAIN CONTENT ── */
.main-content {
  margin-left: 250px;
  padding: 2rem;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  background: white;
  padding: 1.5rem;
  border-radius: var(--r);
  box-shadow: var(--shadow-sm);
}

.page-title h1 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.page-title p {
  color: var(--text-muted);
  font-size: 0.95rem;
}

.btn-primary {
  background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
  color: white;
  border: none;
  padding: 0.85rem 1.75rem;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: var(--shadow-md);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 32px rgba(45, 95, 79, 0.3);
}

/* ── PRODUCTS SECTION ── */
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}

.product-card {
  background: white;
  border-radius: var(--r);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  transition: all 0.3s ease;
}

.product-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-md);
}

.product-image {
  width: 100%;
  height: 200px;
  background: linear-gradient(135deg, rgba(45, 95, 79, 0.1), rgba(244, 168, 69, 0.1));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 3rem;
  border-bottom: 1px solid var(--border);
}

.product-info {
  padding: 1.5rem;
}

.product-header {
  display: flex;
  justify-content: space-between;
  align-items: start;
  gap: 1rem;
  margin-bottom: 1rem;
}

.product-name {
  font-size: 1.25rem;
  font-weight: 700;
}

.product-price {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--accent);
}

.product-quantity {
  color: var(--text-muted);
  font-size: 0.9rem;
  margin-bottom: 1rem;
}

.product-actions {
  display: flex;
  gap: 0.75rem;
}

.btn-small {
  flex: 1;
  padding: 0.6rem;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 600;
  transition: all 0.3s ease;
}

.btn-edit {
  background: var(--accent);
  color: white;
}

.btn-edit:hover {
  background: #E69500;
}

.btn-delete {
  background: var(--danger);
  color: white;
}

.btn-delete:hover {
  background: #DC2626;
}

/* ── MODAL ── */
.modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1000;
  align-items: center;
  justify-content: center;
}

.modal.show {
  display: flex;
}

.modal-content {
  background: white;
  border-radius: var(--r);
  padding: 2rem;
  max-width: 500px;
  width: 90%;
  box-shadow: var(--shadow-lg);
}

.modal-header {
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: var(--text-muted);
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.5rem;
  color: var(--text-dark);
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 0.85rem;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: var(--primary);
  background: rgba(45, 95, 79, 0.02);
  box-shadow: 0 0 0 4px rgba(45, 95, 79, 0.08);
}

.form-group textarea {
  resize: vertical;
  min-height: 100px;
}

.form-actions {
  display: flex;
  gap: 1rem;
  margin-top: 2rem;
}

.btn-cancel {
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

.btn-cancel:hover {
  background: #D1D5DB;
}

.btn-submit {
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

.btn-submit:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}

/* ── EMPTY STATE ── */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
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
  margin-bottom: 2rem;
}

/* ── ALERTS ── */
.alert {
  padding: 1rem;
  border-radius: 8px;
  margin-bottom: 1.5rem;
  display: none;
}

.alert.show {
  display: block;
}

.alert-success {
  background: rgba(16, 185, 129, 0.1);
  color: #065F46;
  border-left: 4px solid var(--success);
}

.alert-error {
  background: rgba(239, 68, 68, 0.1);
  color: #991B1B;
  border-left: 4px solid var(--danger);
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
  .dashboard-container {
    grid-template-columns: 1fr;
  }

  .sidebar {
    width: 100%;
    height: auto;
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
  }

  .sidebar-menu {
    display: none;
    flex-direction: row;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--primary);
    gap: 0;
  }

  .sidebar-menu.open {
    display: flex;
  }

  .sidebar-menu li {
    flex: 1;
  }

  .sidebar-footer {
    position: static;
    margin-top: 1rem;
    width: 100%;
  }

  .btn-logout {
    width: 100%;
  }

  .main-content {
    margin-left: 0;
    padding: 1rem;
  }

  .page-header {
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;
  }

  .products-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
}

@media (max-width: 480px) {
  .page-title h1 {
    font-size: 1.5rem;
  }

  .modal-content {
    padding: 1.5rem;
  }

  .products-grid {
    gap: 1rem;
  }
}
</style>
</head>

<body>

<div class="dashboard-container">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-header">
      🏪 Store
    </div>
    
    <ul class="sidebar-menu">
      <li><a href="#products" class="active">Products</a></li>
      <li><a href="#orders">Orders</a></li>
      <li><a href="index.php">Back to Shop</a></li>
    </ul>

    <div class="sidebar-footer">
      <button class="btn-logout" onclick="logout()">Logout</button>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">

    <!-- ALERTS -->
    <div id="successAlert" class="alert alert-success"></div>
    <div id="errorAlert" class="alert alert-error"></div>

    <!-- PAGE HEADER -->
    <div class="page-header">
      <div class="page-title">
        <h1>Products</h1>
        <p>Manage your store products</p>
      </div>
      <button class="btn-primary" onclick="openAddModal()">+ Add Product</button>
    </div>

    <!-- PRODUCTS GRID -->
    <div id="productsContainer" class="products-grid"></div>

    <!-- EMPTY STATE -->
    <div id="emptyState" class="empty-state" style="display: none;">
      <div class="empty-icon">📦</div>
      <div class="empty-title">No Products Yet</div>
      <div class="empty-description">Start by adding your first product to your store.</div>
      <button class="btn-primary" onclick="openAddModal()">Add Your First Product</button>
    </div>

  </div>

</div>

<!-- ADD/EDIT PRODUCT MODAL -->
<div id="productModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span id="modalTitle">Add Product</span>
      <button class="close-btn" onclick="closeModal()">&times;</button>
    </div>

    <form id="productForm" onsubmit="submitProduct(event)">
      <div class="form-group">
        <label for="productName">Product Name *</label>
        <input type="text" id="productName" required placeholder="e.g., Fresh Apples">
      </div>

      <div class="form-group">
        <label for="productPrice">Price ($) *</label>
        <input type="number" id="productPrice" min="0.01" step="0.01" required placeholder="2.50">
      </div>

      <div class="form-group">
        <label for="productQuantity">Quantity in Stock *</label>
        <input type="number" id="productQuantity" min="0" required placeholder="50">
      </div>

      <div class="form-group">
        <label for="productEmoji">Emoji Icon 🍎</label>
        <input type="text" id="productEmoji" maxlength="2" placeholder="🍎" value="🍎">
      </div>

      <div class="form-group">
        <label for="productDescription">Description</label>
        <textarea id="productDescription" placeholder="Describe your product..."></textarea>
      </div>

      <div class="form-actions">
        <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn-submit">Save Product</button>
      </div>
    </form>
  </div>
</div>

<script>
// Check if user is logged in as seller
document.addEventListener('DOMContentLoaded', function() {
  const currentUser = JSON.parse(localStorage.getItem('fs_current') || 'null');
  const userRole = localStorage.getItem('fs_userRole');

  if (!currentUser || userRole !== 'seller') {
    alert('You are not authorized to access this page.');
    window.location.href = 'index.php';
    return;
  }

  loadProducts();
});

let editingProductId = null;

// Load and display products
function loadProducts() {
  const sellerId = JSON.parse(localStorage.getItem('fs_current')).email;
  const allProducts = JSON.parse(localStorage.getItem('fs_seller_products') || '{}');
  const sellerProducts = allProducts[sellerId] || [];

  const container = document.getElementById('productsContainer');
  const emptyState = document.getElementById('emptyState');

  if (sellerProducts.length === 0) {
    container.style.display = 'none';
    emptyState.style.display = 'block';
    return;
  }

  container.style.display = 'grid';
  emptyState.style.display = 'none';

  container.innerHTML = sellerProducts.map(product => `
    <div class="product-card">
      <div class="product-image">${product.emoji || '🍎'}</div>
      <div class="product-info">
        <div class="product-header">
          <div>
            <div class="product-name">${product.name}</div>
            <div class="product-quantity">${product.quantity} in stock</div>
          </div>
        </div>
        <div class="product-price">$${product.price.toFixed(2)}</div>
        ${product.description ? `<p style="color: var(--text-muted); font-size: 0.9rem; margin: 0.75rem 0;">${product.description}</p>` : ''}
        <div class="product-actions">
          <button class="btn-small btn-edit" onclick="editProduct('${product.id}')">Edit</button>
          <button class="btn-small btn-delete" onclick="deleteProduct('${product.id}')">Delete</button>
        </div>
      </div>
    </div>
  `).join('');
}

// Open add product modal
function openAddModal() {
  editingProductId = null;
  document.getElementById('modalTitle').textContent = 'Add Product';
  document.getElementById('productForm').reset();
  document.getElementById('productEmoji').value = '🍎';
  document.getElementById('productModal').classList.add('show');
}

// Edit product
function editProduct(productId) {
  const sellerId = JSON.parse(localStorage.getItem('fs_current')).email;
  const allProducts = JSON.parse(localStorage.getItem('fs_seller_products') || '{}');
  const sellerProducts = allProducts[sellerId] || [];
  const product = sellerProducts.find(p => p.id === productId);

  if (!product) return;

  editingProductId = productId;
  document.getElementById('modalTitle').textContent = 'Edit Product';
  document.getElementById('productName').value = product.name;
  document.getElementById('productPrice').value = product.price;
  document.getElementById('productQuantity').value = product.quantity;
  document.getElementById('productEmoji').value = product.emoji;
  document.getElementById('productDescription').value = product.description || '';
  document.getElementById('productModal').classList.add('show');
}

// Close modal
function closeModal() {
  document.getElementById('productModal').classList.remove('show');
  editingProductId = null;
}

// Submit product form
function submitProduct(event) {
  event.preventDefault();

  const name = document.getElementById('productName').value.trim();
  const price = parseFloat(document.getElementById('productPrice').value);
  const quantity = parseInt(document.getElementById('productQuantity').value);
  const emoji = document.getElementById('productEmoji').value || '🍎';
  const description = document.getElementById('productDescription').value.trim();

  if (!name || !price || quantity < 0) {
    showError('Please fill in all required fields.');
    return;
  }

  const sellerId = JSON.parse(localStorage.getItem('fs_current')).email;
  const allProducts = JSON.parse(localStorage.getItem('fs_seller_products') || '{}');
  
  if (!allProducts[sellerId]) {
    allProducts[sellerId] = [];
  }

  if (editingProductId) {
    // Update existing product
    const index = allProducts[sellerId].findIndex(p => p.id === editingProductId);
    if (index !== -1) {
      allProducts[sellerId][index] = {
        id: editingProductId,
        name,
        price,
        quantity,
        emoji,
        description,
        updated: new Date().toISOString()
      };
      showSuccess('Product updated successfully!');
    }
  } else {
    // Add new product
    const newProduct = {
      id: Date.now().toString(),
      name,
      price,
      quantity,
      emoji,
      description,
      created: new Date().toISOString()
    };
    allProducts[sellerId].push(newProduct);
    showSuccess('Product added successfully!');
  }

  localStorage.setItem('fs_seller_products', JSON.stringify(allProducts));
  closeModal();
  loadProducts();
}

// Delete product
function deleteProduct(productId) {
  if (!confirm('Are you sure you want to delete this product?')) return;

  const sellerId = JSON.parse(localStorage.getItem('fs_current')).email;
  const allProducts = JSON.parse(localStorage.getItem('fs_seller_products') || '{}');
  
  if (allProducts[sellerId]) {
    allProducts[sellerId] = allProducts[sellerId].filter(p => p.id !== productId);
    localStorage.setItem('fs_seller_products', JSON.stringify(allProducts));
    showSuccess('Product deleted successfully!');
    loadProducts();
  }
}

// Show success message
function showSuccess(message) {
  const alert = document.getElementById('successAlert');
  alert.textContent = message;
  alert.classList.add('show');
  setTimeout(() => alert.classList.remove('show'), 3000);
}

// Show error message
function showError(message) {
  const alert = document.getElementById('errorAlert');
  alert.textContent = message;
  alert.classList.add('show');
  setTimeout(() => alert.classList.remove('show'), 3000);
}

// Logout function
function logout() {
  localStorage.removeItem('fs_current');
  localStorage.removeItem('fs_userRole');
  window.location.href = 'index.php';
}

// Close modal when clicking outside
document.getElementById('productModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeModal();
  }
});
</script>

</body>
</html>
