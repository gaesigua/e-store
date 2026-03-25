<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FruitShop — Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="auth-body">

<div class="auth-wrapper">

  <!-- LEFT PANEL (VISUAL) -->
  <div class="auth-visual">
    <a href="index.php" class="auth-logo">🍃 FruitShop</a>
    <div class="auth-visual-content">
      <p class="auth-tagline">Welcome Back to Your Favorite Fruit Store</p>
      <div class="fruit-float-row">
        <span class="ff" style="--d:0s">🍊</span>
        <span class="ff" style="--d:.25s">🍇</span>
        <span class="ff" style="--d:.5s">🍍</span>
        <span class="ff" style="--d:.75s">🍒</span>
        <span class="ff" style="--d:1s">🥝</span>
      </div>
    </div>
    
    <!-- ROLE INFORMATION SECTION -->
    <div class="role-selection-panel">
      <h3>User Roles</h3>
      <p class="role-panel-subtitle">Different access levels for different users</p>
      
      <div class="role-selection-cards">
        <div class="role-selection-item">
          <div class="role-sel-icon">👨‍💼</div>
          <div class="role-sel-content">
            <span class="role-sel-title">Admin</span>
            <span class="role-sel-desc">Full platform control</span>
          </div>
        </div>
        
        <div class="role-selection-item">
          <div class="role-sel-icon">🏪</div>
          <div class="role-sel-content">
            <span class="role-sel-title">Seller</span>
            <span class="role-sel-desc">Manage your store</span>
          </div>
        </div>

        <div class="role-selection-item">
          <div class="role-sel-icon">🛒</div>
          <div class="role-sel-content">
            <span class="role-sel-title">Customer</span>
            <span class="role-sel-desc">Shop & browse</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="auth-perks">
      <div class="perk"><span class="perk-icon">🎁</span><div><strong>Welcome discount</strong><p>10% off your first order</p></div></div>
      <div class="perk"><span class="perk-icon">🚚</span><div><strong>Free delivery</strong><p>On orders over $45</p></div></div>
      <div class="perk"><span class="perk-icon">📬</span><div><strong>Early access</strong><p>Seasonal drops before anyone else</p></div></div>
    </div>
  </div>

  <!-- RIGHT PANEL (FORM) -->
  <div class="auth-form-panel">
    <div class="auth-form-wrap">

      <div class="auth-header">
        <h1>Sign In</h1>
        <p>Access your account and continue shopping</p>
      </div>

      <!-- SOCIAL BUTTONS -->
      <div class="social-row">
        <button class="social-btn" onclick="socialLogin('Google')">
          <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"/><path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.909-2.259c-.805.54-1.836.86-3.047.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z"/><path fill="#FBBC05" d="M3.964 10.71c-.18-.54-.282-1.117-.282-1.71s.102-1.17.282-1.71V4.958H.957C.347 6.173 0 7.548 0 9s.348 2.827.957 4.042l3.007-2.332z"/><path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"/></svg>
          Sign in with Google
        </button>
        <button class="social-btn" onclick="socialLogin('Facebook')">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.887v2.267h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
          Sign in with Facebook
        </button>
      </div>

      <div class="divider-row"><span>or sign in with email</span></div>

      <!-- LOGIN FORM -->
      <form id="loginForm" novalidate>

        <div class="field-group">
          <label for="loginEmail">Email address</label>
          <div class="input-wrap">
            <span class="input-icon">✉️</span>
            <input type="email" id="loginEmail" class="field" placeholder="you@email.com" autocomplete="email">
          </div>
          <span class="field-error" id="emailErr"></span>
        </div>

        <div class="field-group">
          <label for="loginPass">Password</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" id="loginPass" class="field" placeholder="Enter your password" autocomplete="current-password">
            <button type="button" class="toggle-pass" onclick="togglePass('loginPass', this)" aria-label="Show password">👁️</button>
          </div>
          <span class="field-error" id="passErr"></span>
        </div>

        <div class="field-group">
          <label for="loginRole">Login As</label>
          <select id="loginRole" name="role" class="field" required>
            <option value="customer">Customer</option>
            <option value="seller">Seller</option>
            <option value="admin">Admin</option>
          </select>
        </div>

        <div class="form-error" id="loginError"></div>

        <button type="submit" class="btn-auth" id="loginBtn">
          <span class="btn-text">Sign In</span>
          <span class="btn-loader" aria-hidden="true"></span>
        </button>

      </form>

      <p class="switch-link">
        Don't have an account? <a href="signup.php">Sign up →</a>
      </p>

    </div>
  </div>

</div>

<script src="auth.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Get role dropdown if it exists
  const roleSelect = document.querySelector('select[name="role"]');
  let selectedRole = 'customer';
  
  if (roleSelect) {
    roleSelect.addEventListener('change', function() {
      selectedRole = this.value;
    });
  }
  
  // Login form handler
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      clearErrors();
      
      const email = document.getElementById('loginEmail').value.trim();
      const password = document.getElementById('loginPass').value;
      const roleElement = document.querySelector('select[name="role"]');
      const role = roleElement ? roleElement.value : 'customer';
      
      let valid = true;
      
      if (!email || !email.includes('@')) {
        showError('emailErr', 'Please enter a valid email address.');
        valid = false;
      }
      
      if (!password) {
        showError('passErr', 'Password is required.');
        valid = false;
      }
      
      if (!valid) return;
      
      setLoading(true, 'loginBtn');
      
      // Call API to login
      const result = await apiLogin(email, password, role);
      
      if (result.success && result.user) {
        // Store user data
        localStorage.setItem('user', JSON.stringify(result.user));
        
        showSuccess('loginBtn', 'Signing in...');
        await delay(1000);
        
        // Redirect based on role
        if (result.user.role === 'seller') {
          window.location.href = 'seller-dashboard.php';
        } else if (result.user.role === 'admin') {
          window.location.href = 'admin-dashboard.php';
        } else {
          window.location.href = 'index.php';
        }
      } else {
        setLoading(false, 'loginBtn');
        showFormError('loginError', result.message || 'Invalid email or password. Please try again.');
      }
    });
  }
});
</script>

</body>
</html>
