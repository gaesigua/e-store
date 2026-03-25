  <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>API Test Tool — FruitShop</title>
<link rel="stylesheet" href="style.css">
<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary: #2D5F4F;
  --accent: #F4A845;
  --bg-light: #FAFAFA;
  --text-dark: #1A1A1A;
  --border: #E8E8E8;
  --success: #10B981;
  --danger: #EF4444;
}

body {
  background: linear-gradient(135deg, var(--primary) 0%, #1F3F33 100%);
  color: var(--text-dark);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  min-height: 100vh;
  padding: 2rem;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
}

.card {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
}

h1, h2 {
  color: white;
  margin-bottom: 2rem;
  text-align: center;
  grid-column: 1 / -1;
}

h2 {
  color: var(--text-dark);
  font-size: 1.25rem;
  margin-bottom: 1rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

select, input, textarea {
  width: 100%;
  padding: 0.75rem;
  border: 2px solid var(--border);
  border-radius: 8px;
  font-family: inherit;
  font-size: 0.95rem;
  transition: all 0.2s;
}

select:focus, input:focus, textarea:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(45, 95, 79, 0.1);
}

textarea {
  resize: vertical;
  min-height: 100px;
  font-family: 'Courier New', monospace;
  font-size: 0.85rem;
}

.button-group {
  display: flex;
  gap: 1rem;
  margin-top: 1.5rem;
}

button {
  flex: 1;
  padding: 0.85rem;
  background: var(--primary);
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.2s;
}

button:hover {
  background: #1F3F33;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

button.secondary {
  background: var(--border);
  color: var(--text-dark);
}

button.secondary:hover {
  background: #D1D5DB;
}

.response {
  background: var(--bg-light);
  border-left: 4px solid var(--primary);
  padding: 1rem;
  border-radius: 6px;
  margin-top: 1rem;
  font-family: 'Courier New', monospace;
  font-size: 0.85rem;
  max-height: 300px;
  overflow-y: auto;
}

.response.success {
  border-left-color: var(--success);
  background: rgba(16, 185, 129, 0.05);
}

.response.error {
  border-left-color: var(--danger);
  background: rgba(239, 68, 68, 0.05);
}

.preset-buttons {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0.75rem;
  margin-bottom: 1.5rem;
}

.preset-buttons button {
  padding: 0.6rem;
  font-size: 0.85rem;
  background: var(--accent);
}

.preset-buttons button:hover {
  background: #E69500;
}

@media (max-width: 1024px) {
  .container {
    grid-template-columns: 1fr;
  }
}

</style>
</head>

<body>

<h1>🍎 FruitShop API Test Tool</h1>

<div class="container">

  <!-- REQUEST BUILDER -->
  <div class="card">
    <h2>📤 Request Builder</h2>

    <div class="preset-buttons">
      <button onclick="loadPreset('login_admin')">Login Admin</button>
      <button onclick="loadPreset('get_users')">Get All Users</button>
      <button onclick="loadPreset('list_products')">List Products</button>
      <button onclick="loadPreset('get_cart')">Get Cart</button>
    </div>

    <div class="form-group">
      <label for="endpoint">API Endpoint</label>
      <select id="endpoint">
        <option value="">-- SELECT ENDPOINT --</option>
        <optgroup label="Users">
          <option value="users.php?action=register">Register User</option>
          <option value="users.php?action=login">Login User</option>
          <option value="users.php?action=get_all">Get All Users</option>
          <option value="users.php?action=update_role">Update User Role</option>
          <option value="users.php?action=block_user">Block User</option>
        </optgroup>
        <optgroup label="Products">
          <option value="products.php?action=create">Create Product</option>
          <option value="products.php?action=list">List Products</option>
          <option value="products.php?action=get">Get Product</option>
          <option value="products.php?action=search">Search Products</option>
          <option value="products.php?action=seller_products">Seller Products</option>
        </optgroup>
        <optgroup label="Orders & Cart">
          <option value="orders.php?action=create_order">Create Order</option>
          <option value="orders.php?action=list_orders">List Orders</option>
          <option value="orders.php?action=get_cart">Get Cart</option>
          <option value="orders.php?action=add_to_cart">Add to Cart</option>
        </optgroup>
      </select>
    </div>

    <div class="form-group">
      <label for="method">HTTP Method</label>
      <select id="method">
        <option value="GET">GET</option>
        <option value="POST">POST</option>
        <option value="PUT">PUT</option>
        <option value="DELETE">DELETE</option>
      </select>
    </div>

    <div class="form-group">
      <label for="requestBody">Request Body (JSON)</label>
      <textarea id="requestBody" placeholder='{"email": "admin@fruitshop.com", "password": "admin123"}'></textarea>
    </div>

    <div class="button-group">
      <button onclick="sendRequest()">🚀 Send Request</button>
      <button class="secondary" onclick="clearForm()">Clear</button>
    </div>
  </div>

  <!-- RESPONSE VIEWER -->
  <div class="card">
    <h2>📥 Response</h2>
    <div id="responseContainer" class="response">
      Responses will appear here...
    </div>
    <button style="margin-top: 1rem;" onclick="copyResponse()">📋 Copy Response</button>
  </div>

</div>

<script>
const API_BASE_URL = 'http://localhost/e-store/api/';

// Preset configurations
const presets = {
  'login_admin': {
    endpoint: 'users.php?action=login',
    method: 'POST',
    body: { email: 'admin@fruitshop.com', password: 'admin123' }
  },
  'login_seller': {
    endpoint: 'users.php?action=login',
    method: 'POST',
    body: { email: 'farmer@fruitshop.com', password: 'seller123' }
  },
  'get_users': {
    endpoint: 'users.php?action=get_all',
    method: 'GET',
    body: {}
  },
  'list_products': {
    endpoint: 'products.php?action=list&page=1&limit=10',
    method: 'GET',
    body: {}
  },
  'search_apple': {
    endpoint: 'products.php?action=search?q=apple',
    method: 'GET',
    body: {}
  },
  'get_cart': {
    endpoint: 'orders.php?action=get_cart&user_id=2',
    method: 'GET',
    body: {}
  }
};

function loadPreset(presetName) {
  const preset = presets[presetName];
  if (!preset) return;

  document.getElementById('endpoint').value = preset.endpoint;
  document.getElementById('method').value = preset.method;
  document.getElementById('requestBody').value = JSON.stringify(preset.body, null, 2);
}

async function sendRequest() {
  const endpoint = document.getElementById('endpoint').value;
  const method = document.getElementById('method').value;
  const bodyText = document.getElementById('requestBody').value;

  if (!endpoint) {
    alert('Please select an endpoint');
    return;
  }

  const url = API_BASE_URL + endpoint;
  const options = { method };

  if (method !== 'GET' && bodyText) {
    try {
      options.body = JSON.stringify(JSON.parse(bodyText));
      options.headers = { 'Content-Type': 'application/json' };
    } catch (e) {
      alert('Invalid JSON in request body');
      return;
    }
  }

  try {
    const response = await fetch(url, options);
    const data = await response.json();
    displayResponse(data, response.ok);
  } catch (error) {
    displayResponse({ error: error.message }, false);
  }
}

function displayResponse(data, isSuccess) {
  const container = document.getElementById('responseContainer');
  container.textContent = JSON.stringify(data, null, 2);
  container.className = 'response ' + (isSuccess ? 'success' : 'error');
}

function copyResponse() {
  const container = document.getElementById('responseContainer');
  const text = container.textContent;
  navigator.clipboard.writeText(text).then(() => {
    alert('Response copied to clipboard!');
  });
}

function clearForm() {
  document.getElementById('endpoint').value = '';
  document.getElementById('method').value = 'GET';
  document.getElementById('requestBody').value = '';
  document.getElementById('responseContainer').textContent = 'Responses will appear here...';
  document.getElementById('responseContainer').className = 'response';
}

// Load first preset on page load
window.addEventListener('load', () => {
  loadPreset('login_admin');
});
</script>

</body>
</html>
