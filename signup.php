<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account — FruitShop</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-wrapper">

  <!-- LEFT PANEL -->
  <div class="auth-visual">
    <a href="index.html" class="auth-logo">🍃 FruitShop</a>
    <div class="auth-visual-content">
      <p class="auth-tagline">Join thousands of<br>fresh fruit lovers.</p>
      <div class="fruit-float-row">
        <span class="ff" style="--d:0s">🍊</span>
        <span class="ff" style="--d:.25s">🍇</span>
        <span class="ff" style="--d:.5s">🍍</span>
        <span class="ff" style="--d:.75s">🍒</span>
        <span class="ff" style="--d:1s">🥝</span>
      </div>
    </div>
    
    <!-- ROLE SELECTION SECTION -->
    <div class="role-selection-panel">
      <h3>Choose Your Role</h3>
      <p class="role-panel-subtitle">What will you do on FruitShop?</p>
      
      <div class="role-selection-cards">
        <div class="role-selection-item">
          <input type="radio" id="roleCustomer" name="userRole" value="customer" checked>
          <label for="roleCustomer">
            <div class="role-sel-icon">🛒</div>
            <div class="role-sel-content">
              <span class="role-sel-title">Customer</span>
              <span class="role-sel-desc">Shop & browse products</span>
            </div>
          </label>
        </div>
        
        <div class="role-selection-item">
          <input type="radio" id="roleSeller" name="userRole" value="seller">
          <label for="roleSeller">
            <div class="role-sel-icon">🏪</div>
            <div class="role-sel-content">
              <span class="role-sel-title">Seller</span>
              <span class="role-sel-desc">Sell your products</span>
            </div>
          </label>
        </div>
      </div>
      
      <p class="role-note">For admin access, please <a href="#" class="role-link">contact support</a></p>
    </div>
    
    <div class="auth-perks">
      <div class="perk"><span class="perk-icon">🎁</span><div><strong>Welcome discount</strong><p>10% off your first order</p></div></div>
      <div class="perk"><span class="perk-icon">🚚</span><div><strong>Free delivery</strong><p>On orders over $45</p></div></div>
      <div class="perk"><span class="perk-icon">📬</span><div><strong>Early access</strong><p>Seasonal drops before anyone else</p></div></div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="auth-form-panel">
    <div class="auth-form-wrap">

      <div class="auth-header">
        <h1>Create your account</h1>
        <p>It's free and only takes a minute</p>
      </div>

      <!-- SOCIAL BUTTONS -->
      <div class="social-row">
        <button class="social-btn" onclick="socialLogin('Google')">
          <svg width="18" height="18" viewBox="0 0 18 18"><path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"/><path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.909-2.259c-.805.54-1.836.86-3.047.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z"/><path fill="#FBBC05" d="M3.964 10.71c-.18-.54-.282-1.117-.282-1.71s.102-1.17.282-1.71V4.958H.957C.347 6.173 0 7.548 0 9s.348 2.827.957 4.042l3.007-2.332z"/><path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"/></svg>
          Sign up with Google
        </button>
        <button class="social-btn" onclick="socialLogin('Facebook')">
          <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.93-1.956 1.887v2.267h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
          Sign up with Facebook
        </button>
      </div>

      <div class="divider-row"><span>or sign up with email</span></div>

      <!-- SIGNUP FORM -->
      <form id="signupForm" novalidate>

        <div class="field-row-2">
          <div class="field-group">
            <label for="firstName">First name</label>
            <div class="input-wrap">
              <span class="input-icon">👤</span>
              <input type="text" id="firstName" class="field" placeholder="James" autocomplete="given-name">
            </div>
            <span class="field-error" id="firstErr"></span>
          </div>
          <div class="field-group">
            <label for="lastName">Last name</label>
            <div class="input-wrap">
              <input type="text" id="lastName" class="field" placeholder="Oliver" autocomplete="family-name">
            </div>
            <span class="field-error" id="lastErr"></span>
          </div>
        </div>

        <div class="field-group">
          <label for="signupEmail">Email address</label>
          <div class="input-wrap">
            <span class="input-icon">✉️</span>
            <input type="email" id="signupEmail" class="field" placeholder="you@email.com" autocomplete="email">
          </div>
          <span class="field-error" id="emailErr"></span>
        </div>

        <div class="field-group">
          <label for="signupPass">Password</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" id="signupPass" class="field" placeholder="At least 8 characters" autocomplete="new-password" oninput="updateStrength(this.value)">
            <button type="button" class="toggle-pass" onclick="togglePass('signupPass', this)" aria-label="Show password">👁️</button>
          </div>
          <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
          <span class="strength-label" id="strengthLabel"></span>
          <span class="field-error" id="passErr"></span>
        </div>

        <div class="field-group">
          <label for="confirmPass">Confirm password</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" id="confirmPass" class="field" placeholder="Repeat your password" autocomplete="new-password">
            <button type="button" class="toggle-pass" onclick="togglePass('confirmPass', this)" aria-label="Show password">👁️</button>
          </div>
          <span class="field-error" id="confirmErr"></span>
        </div>

        <label class="checkbox-row">
          <input type="checkbox" id="agreeTerms">
          <span class="checkmark"></span>
          <span>I agree to the <a href="#" class="inline-link">Terms of Service</a> and <a href="#" class="inline-link">Privacy Policy</a></span>
        </label>

        <label class="checkbox-row">
          <input type="checkbox" id="agreeMarketing" checked>
          <span class="checkmark"></span>
          <span>Send me deals, seasonal picks and news</span>
        </label>

        <div class="form-error" id="signupError"></div>

        <button type="submit" class="btn-auth" id="signupBtn">
          <span class="btn-text">Create account</span>
          <span class="btn-loader" aria-hidden="true"></span>
        </button>

      </form>

      <p class="switch-link">
        Already have an account? <a href="login.html">Sign in →</a>
      </p>

    </div>
  </div>

</div>

<script src="auth.js"></script>
<script>
function updateStrength(val) {
  const fill  = document.getElementById('strengthFill');
  const label = document.getElementById('strengthLabel');
  if (!val) { fill.style.width='0'; fill.className='strength-fill'; label.textContent=''; return; }
  let score = 0;
  if (val.length >= 8)  score++;
  if (val.length >= 12) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const levels = ['','weak','fair','good','strong','strong'];
  const labels = ['','Weak','Fair','Good','Strong','Strong'];
  fill.style.width = (score * 20) + '%';
  fill.className = 'strength-fill ' + (levels[score] || '');
  label.textContent = labels[score] || '';
  label.className = 'strength-label ' + (levels[score] || '');
}

document.addEventListener('DOMContentLoaded', function() {
  const signupForm = document.getElementById('signupForm');
  if (signupForm) {
    signupForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      clearErrors();

      const first   = document.getElementById('firstName').value.trim();
      const last    = document.getElementById('lastName').value.trim();
      const email   = document.getElementById('signupEmail').value.trim();
      const pass    = document.getElementById('signupPass').value;
      const confirm = document.getElementById('confirmPass').value;
      const phone   = document.getElementById('phone') ? document.getElementById('phone').value.trim() : '';
      const terms   = document.getElementById('agreeTerms').checked;
      const roleRadio = document.querySelector('input[name="userRole"]:checked');
      const role = roleRadio ? roleRadio.value : 'customer';
      
      let valid = true;

      if (!first)  { showError('firstErr',   'First name is required.');         valid = false; }
      if (!last)   { showError('lastErr',    'Last name is required.');           valid = false; }
      if (!email || !email.includes('@')) { showError('emailErr', 'Enter a valid email.'); valid = false; }
      if (pass.length < 8) { showError('passErr', 'Password must be at least 8 characters.'); valid = false; }
      if (pass !== confirm) { showError('confirmErr', 'Passwords do not match.'); valid = false; }
      if (!terms) { showFormError('signupError', 'Please accept the Terms of Service to continue.'); valid = false; }
      if (!valid) return;

      setLoading(true, 'signupBtn');
      
      // Call API to create account
      const result = await apiSignup(first, last, email, pass, role, phone);

      if (result.success) {
        showSuccess('signupBtn', 'Account created! 🎉');
        await delay(1500);
        // Redirect to login
        window.location.href = 'login.php';
      } else {
        setLoading(false, 'signupBtn');
        showFormError('signupError', result.message || 'Signup failed. Please try again.');
      }
    });
  }
});
</script>
</body>
</html>
