<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<nav class="navbar">

<h1 class="logo">FruitShop</h1>

<ul class="nav-links">
<li><a href="index.php">Home</a></li>
<li><a href="checkout.php">checkout</a></li>
<li><a href="cart.php">Cart</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>

<div class="menu-toggle">☰</div>

</nav>

</header>


<section class="checkout">

<h2>Checkout</h2>

<div class="checkout-container">

<!-- CUSTOMER FORM -->

<div class="customer-info">

<h3>Customer Information</h3>

<form id="checkout-form">

<input type="text" placeholder="Full Name" required>

<input type="tel" placeholder="Phone Number" required>

<input type="text" placeholder="Delivery Address" required>

<button type="submit" class="btn">Place Order</button>

</form>

</div>


<!-- ORDER SUMMARY -->

<div class="order-summary">

<h3>Order Summary</h3>

<div id="checkout-items"></div>

<h4 id="checkout-total"></h4>

</div>

</div>

</section>


<footer>
<p>© 2026 Fresh Fruit Store</p>
</footer>

<script src="js/script.js"></script>

</body>

</html>
```
