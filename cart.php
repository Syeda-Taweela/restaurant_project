<?php
session_start();

// Remove item
if (isset($_GET['remove'])) {
  $removeIndex = intval($_GET['remove']);
  unset($_SESSION['cart'][$removeIndex]);
  $_SESSION['cart'] = array_values($_SESSION['cart']);
  header("Location: cart.php");
  exit();
}

// Clear cart
if (isset($_GET['clear'])) {
  unset($_SESSION['cart']);
  header("Location: cart.php");
  exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html>
   <header>
    <nav>
      <h1 class="logo">Asian_Food_Market</h1>
      <ul>
         <li><a href="index.html">Home</a></li>
         <li><a href="#menu">Menu</a></li>
         <li><a href="#contact">Contact</a></li>
         <li><a href="register.php">Register</a></li>
         <li><a href="login.php">Login</a></li>
         <li><a href="order.php">Order</a></li>
         <li><a href="menu_cart.php">Add to cart</a></li>
         <li><a href="reservation.php">Reserve Table</a></li>
      </ul>
    </nav>
  </header>
<head>
  <title>Your Cart</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table { width: 80%; margin: auto; border-collapse: collapse; margin-top: 30px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
    th { background-color: #222; color: white; }
    .total { font-weight: bold; background-color:burlywood; color: white; }
    .center { text-align: center; margin-top: 20px; }
    .btn { background:#222 ;color:burlywood; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin: 5px; }
  </style>
</head>
<body>
  <h2 class="center">🛒 Your Shopping Cart</h2>
  <?php if (count($cart) > 0): ?>
    <table>
      <tr><th>Item</th><th>Price (TK)</th><th>Action</th></tr>
      <?php foreach ($cart as $index => $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['item']) ?></td>
          <td><?= number_format($item['price'], 2) ?></td>
          <td><a href="cart.php?remove=<?= $index ?>" class="btn">❌ Remove</a></td>
        </tr>
        <?php $total += $item['price']; ?>
      <?php endforeach; ?>
      <tr class="total">
        <td colspan="2">Total</td>
        <td>TK <?= number_format($total, 2) ?></td>
      </tr>
    </table>
    <div class="center">
      <a href="payment.php" class="btn">Proceed to Payment</a>
      <a href="cart.php?clear=1" class="btn">🧹 Clear Cart</a>
    </div>
  <?php else: ?>
    <p class="center">Your cart is empty. <a href="menu_cart.php">Back to Menu</a></p>
  <?php endif; ?>
</body>
</html>
