const menu = document.querySelector(".menu-toggle");
const nav = document.querySelector(".nav-links");

menu.addEventListener("click", () => {

nav.classList.toggle("active");


const menu = document.querySelector(".menu-toggle");
const nav = document.querySelector(".nav-links");

menu.addEventListener("click", () => {
nav.classList.toggle("active");
});


/* CART SYSTEM */

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(name, price){

cart.push({
name:name,
price:price
});

localStorage.setItem("cart", JSON.stringify(cart));

alert(name + " added to cart");

};



/* DISPLAY CART */

function displayCart(){

const cartItems = document.getElementById("cart-items");
const cartTotal = document.getElementById("cart-total");

if(!cartItems) return;

cartItems.innerHTML = "";

let total = 0;

cart.forEach((item,index)=>{

total += item.price;

cartItems.innerHTML += `
<div class="cart-item">
<span>${item.name}</span>
<span>$${item.price}</span>
<button onclick="removeItem(${index})">Remove</button>
</div>
`;

});

cartTotal.innerText = "Total: $" + total.toFixed(2);

}


/* REMOVE ITEM */

function removeItem(index){

cart.splice(index,1);

localStorage.setItem("cart", JSON.stringify(cart));

displayCart();

}


/* CLEAR CART */

function clearCart(){

cart = [];

localStorage.setItem("cart", JSON.stringify(cart));

displayCart();

}


/* LOAD CART WHEN PAGE OPENS */

displayCart();

/* DISPLAY CHECKOUT ITEMS */

function displayCheckout(){

const items = document.getElementById("checkout-items");
const totalElement = document.getElementById("checkout-total");

if(!items) return;

items.innerHTML = "";

let total = 0;

cart.forEach(item => {

total += item.price;

items.innerHTML += `
<p>${item.name} - $${item.price}</p>
`;

});

totalElement.innerText = "Total: $" + total.toFixed(2);

}

displayCheckout();


/* PLACE ORDER */

const form = document.getElementById("checkout-form");

if(form){

form.addEventListener("submit", function(e){

e.preventDefault();

alert("🎉 Order placed successfully!");

localStorage.removeItem("cart");

window.location.href = "index.html";
})
}

/* ═══════════════════════════════════════
   FruitShop — auth.js
   Shared utilities for login & signup
═══════════════════════════════════════ */

// ── HELPERS ──────────────────────────

function delay(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

function showError(fieldId, message) {
  const el = document.getElementById(fieldId);
  if (!el) return;
  el.textContent = message;
  // mark the related input as errored
  const wrap = el.previousElementSibling;
  if (wrap) {
    const input = wrap.querySelector('.field') || wrap;
    input.classList?.add('error');
  }
}

function showFormError(id, message) {
  const el = document.getElementById(id);
  if (!el) return;
  el.textContent = message;
  el.classList.add('show');
}

function clearErrors() {
  document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
  document.querySelectorAll('.field.error').forEach(el => el.classList.remove('error'));
  document.querySelectorAll('.form-error').forEach(el => {
    el.textContent = '';
    el.classList.remove('show');
  });
}

function setLoading(on, btnId) {
  const btn = document.getElementById(btnId);
  if (!btn) return;
  btn.disabled = on;
  btn.classList.toggle('loading', on);
}

function showSuccess(btnId, text) {
  const btn = document.getElementById(btnId);
  if (!btn) return;
  btn.classList.remove('loading');
  btn.classList.add('success');
  const textEl = btn.querySelector('.btn-text');
  if (textEl) textEl.textContent = '✓ ' + text;
}

// ── PASSWORD VISIBILITY ──────────────

function togglePass(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const isText = input.type === 'text';
  input.type = isText ? 'password' : 'text';
  btn.textContent = isText ? '👁️' : '🙈';
  btn.style.opacity = isText ? '0.4' : '0.8';
}

// ── SOCIAL LOGIN STUB ──────────────

function socialLogin(provider) {
  // In production, replace with real OAuth flow
  const btn = event.currentTarget;
  const orig = btn.innerHTML;
  btn.disabled = true;
  btn.style.opacity = '0.65';
  btn.innerHTML = `<span style="display:flex;align-items:center;gap:.5rem;justify-content:center;">
    <span style="width:16px;height:16px;border:2px solid #ccc;border-top-color:var(--grove);border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span>
    Connecting to ${provider}…
  </span>`;
  setTimeout(() => {
    btn.disabled = false;
    btn.style.opacity = '1';
    btn.innerHTML = orig;
    alert(`${provider} OAuth would connect here.\n\nFor this demo, use the email form instead.\nDemo credentials (login): demo@fruitshop.com / demo1234`);
  }, 1400);
}

// ── AUTH STATE HELPERS ───────────────

function getCurrentUser() {
  try {
    return JSON.parse(localStorage.getItem('fs_current') || 'null');
  } catch (e) {
    return null;
  }
}

function logout() {
  localStorage.removeItem('fs_current');
  window.location.href = 'login.html';
}

// ── UPDATE NAVBAR IF LOGGED IN ───────
// Call this from any page to show user's name in nav
function updateNavForAuth() {
  const user = getCurrentUser();
  if (!user) return;
  const logo = document.querySelector('.logo');
  if (logo) {
    // Optionally add a greeting next to the logo — non-intrusive
  }
  // Swap "Login" links to show user name
  document.querySelectorAll('a[href="login.html"]').forEach(a => {
    a.textContent = '👤 ' + user.name.split(' ')[0];
    a.href = '#';
    a.onclick = (e) => { e.preventDefault(); if (confirm('Sign out?')) logout(); };
  });
}

document.addEventListener('DOMContentLoaded', updateNavForAuth)

function switchTo(tab) {
  const loginLeft   = document.getElementById('left-login');
  const registerLeft = document.getElementById('left-register');
  const loginForm   = document.getElementById('form-login');
  const registerForm = document.getElementById('form-register');

  if (tab === 'register') {
    loginLeft.style.display    = 'none';
    registerLeft.style.display = 'flex';
    loginForm.classList.remove('active');
    registerForm.classList.add('active');
  } else {
    loginLeft.style.display    = 'block';
    registerLeft.style.display = 'none';
    loginForm.classList.add('active');
    registerForm.classList.remove('active');
  }
}

function selectRole(el) {
  el.closest('.role-select-row')
    .querySelectorAll('.role-tab')
    .forEach(t => t.classList.remove('active'));
  el.classList.add('active');
}
