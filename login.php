<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            echo "✅ Login successful! Welcome, " . $user["username"];
        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ Email not found.";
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
  <title>Login</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body style="background:url('./assets/5096160.jpg') no-repeat center center/cover;">
  <form method="POST" action="login.php">
    <br><h2 style="color: antiquewhite;">Login</h2></br>
    <input type="email" name="email" placeholder="Email" required />
    <input type="password" name="password" placeholder="Password" required />
    <button type="submit">Login</button>
  </form>
  <h2 style="text-align: center;color:white"><b>Don't have an account ?</b><a href="register.php"style="color:white">Register Now</a></h2>
</body>

</html>
