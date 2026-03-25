
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Cart</title>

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


<section class="cart-page">

<h2>Your Shopping Cart</h2>

<div id="cart-items"></div>

<h3 id="cart-total"></h3>

<button onclick="clearCart()" class="btn">Clear Cart</button>

<a href="checkout.php" class="btn">Checkout</a>

</section>


<footer>
<p>© 2026 Fresh Fruit Store</p>
</footer>

<script src="script.js"></script>

</body>
</html>
