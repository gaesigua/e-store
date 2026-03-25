/* ── AUTH.JS — Handles signup/login authentication ── */

const API_URL = 'http://localhost/e-store/api';

// Show error message
function showError(elementId, message) {
  const el = document.getElementById(elementId);
  if (el) {
    el.textContent = message;
    el.classList.add('show');
  }
}

// Clear all errors
function clearErrors() {
  const errorEls = document.querySelectorAll('.field-error, .form-error');
  errorEls.forEach(el => {
    el.textContent = '';
    el.classList.remove('show');
  });
}

// Show form level error
function showFormError(elementId, message) {
  const el = document.getElementById(elementId);
  if (el) {
    el.textContent = message;
    el.classList.add('show');
  }
}

// Set loading state
function setLoading(loading, buttonId) {
  const btn = document.getElementById(buttonId);
  if (!btn) return;
  
  const text = btn.querySelector('.btn-text');
  const loader = btn.querySelector('.btn-loader');
  
  if (loading) {
    btn.disabled = true;
    if (text) text.style.opacity = '0.5';
    if (loader) loader.style.display = 'inline';
  } else {
    btn.disabled = false;
    if (text) text.style.opacity = '1';
    if (loader) loader.style.display = 'none';
  }
}

// Show success message
function showSuccess(buttonId, message) {
  const btn = document.getElementById(buttonId);
  if (!btn) return;
  
  const text = btn.querySelector('.btn-text');
  if (text) text.textContent = message;
}

// Delay utility
function delay(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

// Toggle password visibility
function togglePass(fieldId, btn) {
  const field = document.getElementById(fieldId);
  if (!field) return;
  
  if (field.type === 'password') {
    field.type = 'text';
    btn.textContent = '🙈';
  } else {
    field.type = 'password';
    btn.textContent = '👁️';
  }
}

// Social login handler
function socialLogin(provider) {
  alert(`${provider} login would be implemented here`);
}

// Update password strength indicator
function updateStrength(val) {
  const fill = document.getElementById('strengthFill');
  const label = document.getElementById('strengthLabel');
  
  if (!val || !fill || !label) return;
  
  let score = 0;
  
  // Length check
  if (val.length >= 8) score++;
  if (val.length >= 12) score++;
  
  // Character variety checks
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  
  const levels = ['', 'weak', 'fair', 'good', 'strong', 'strong'];
  const labels = ['', 'Weak', 'Fair', 'Good', 'Strong', 'Strong'];
  
  fill.style.width = (score * 20) + '%';
  fill.className = 'strength-fill ' + (levels[score] || '');
  label.textContent = labels[score] || '';
  label.className = 'strength-label ' + (levels[score] || '');
}

// Get selected role
function getSelectedRole() {
  const roleRadio = document.querySelector('input[name="userRole"]:checked');
  return roleRadio ? roleRadio.value : 'customer';
}

// API call helper for login
async function apiLogin(email, password, role) {
  try {
    const response = await fetch(`${API_URL}/auth.php?action=login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        email: email,
        password: password,
        role: role
      })
    });
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error('API Error:', error);
    return { success: false, message: 'Network error. Please check your connection.' };
  }
}

// API call helper for signup
async function apiSignup(firstName, lastName, email, password, role, phone) {
  try {
    const response = await fetch(`${API_URL}/auth.php?action=signup`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        first_name: firstName,
        last_name: lastName,
        email: email,
        password: password,
        role: role,
        phone: phone
      })
    });
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error('API Error:', error);
    return { success: false, message: 'Network error. Please check your connection.' };
  }
}


// Initialize signup form
document.addEventListener('DOMContentLoaded', function() {
  const signupForm = document.getElementById('signupForm');
  
  if (signupForm) {
    signupForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      clearErrors();
      
      const firstName = document.getElementById('firstName').value.trim();
      const lastName = document.getElementById('lastName').value.trim();
      const email = document.getElementById('signupEmail').value.trim();
      const password = document.getElementById('signupPass').value;
      const confirmPassword = document.getElementById('confirmPass').value;
      const agreeTerms = document.getElementById('agreeTerms').checked;
      const phone = document.getElementById('phone') ? document.getElementById('phone').value.trim() : '';
      const role = getSelectedRole();
      
      let isValid = true;
      
      // Validation
      if (!firstName) {
        showError('firstErr', 'First name is required.');
        isValid = false;
      }
      
      if (!lastName) {
        showError('lastErr', 'Last name is required.');
        isValid = false;
      }
      
      if (!email || !email.includes('@')) {
        showError('emailErr', 'Enter a valid email address.');
        isValid = false;
      }
      
      if (password.length < 8) {
        showError('passErr', 'Password must be at least 8 characters.');
        isValid = false;
      }
      
      if (password !== confirmPassword) {
        showError('confirmErr', 'Passwords do not match.');
        isValid = false;
      }
      
      if (!agreeTerms) {
        showFormError('signupError', 'Please accept the Terms of Service to continue.');
        isValid = false;
      }
      
      if (!isValid) return;
      
      // Show loading state
      setLoading(true, 'signupBtn');
      
      // Call API to create account
      const result = await apiSignup(firstName, lastName, email, password, role, phone);
      
      if (result.success) {
        showSuccess('signupBtn', 'Account created! 🎉');
        await delay(1500);
        
        // Redirect to login page
        window.location.href = 'login.php';
      } else {
        setLoading(false, 'signupBtn');
        showFormError('signupError', result.message || 'Signup failed. Please try again.');
      }
    });
  }
  
  // Handle role selection visual feedback
  const roleRadios = document.querySelectorAll('input[name="userRole"]');
  roleRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      console.log('Role selected:', this.value);
    });
  });
});
