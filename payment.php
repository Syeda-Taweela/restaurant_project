<?php
// payment.php – Simulated Payment Integration
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $phone = $_POST['phone'];
  $amount = floatval($_POST['amount']);
  $method = $_POST['method'];
  $status = 'paid';
  $conn->query("INSERT INTO payments (name, phone, amount, method, status) VALUES ('$name', '$phone', $amount, '$method', '$status')");
  $message = "✅ Payment Successful. Thank you!";
}
?>

<!DOCTYPE html>
<html>
   <header>
    <nav>
      <h1 class="logo">Asian_Food_Market</h1>
      <ul>
         <li><a href="index.html">Home</a></li>
         <li><a href="menu.html">Menu</a></li>
         <li><a href="#contact">Contact</a></li>
         <li><a href="register.php">Register</a></li>
         <li><a href="login.php">Login</a></li>
         <li><a href="order.php">Order</a></li>
         <li><a href="menu_cart.php">Add to cart</a></li>
         <li><a href="reservation.php">Reserve Table</a></li>
         <li><a href="payment.php">Make a Payment</a></li>
      </ul>
    </nav>
  </header>
<head>
  <title>Make a Payment</title>
  <style>
    body { font-family: Arial; padding: 30px; max-width: 500px; margin: auto; }
    form { display: flex; flex-direction: column; gap: 10px; }
    input, select, button { padding: 10px; font-size: 1rem; }
    .success { background: #d4edda; color: #155724; padding: 10px; margin-top: 20px; }
  </style>
</head>
<body>
  <h2>💳 Payment Portal</h2>

  <?php if (isset($message)): ?>
    <div class="success"><?= $message ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <select name="method" required>
      <option value="Bkash">Bkash</option>
      <option value="Nagad">Nagad</option>
      <option value="Card">Card</option>
    </select>
    <button type="submit">Pay Now</button>
  </form>
</body>
</html>
