<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $item = $_POST["item"];
    $quantity = $_POST["quantity"];

    $sql = "INSERT INTO orders (name, phone, item, quantity) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $phone, $item, $quantity);

    if ($stmt->execute()) {
        echo "✅ Order placed successfully!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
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
      </ul>
    </nav>
  </header>
<head>
  <title>Order</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body style="background:url('./assets/register.avif') no-repeat center center/cover;">
  <form method="POST" action="order.php">
    <br><h2 style="text-align: center;color:antiquewhite">Place Order</h2></br>
    <input type="text" name="name" placeholder="Your Name" required />
    <input type="text" name="phone" placeholder="Phone Number" required />
    <input type="text" name="item" placeholder="Food Item" required />
    <input type="number" name="quantity" placeholder="Quantity" required />
    <button type="submit">Order Now</button>
  </form>
</body>
</html>
