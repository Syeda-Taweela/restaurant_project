<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $guests = $_POST["guests"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $special_requests = $_POST["requests"];

    $sql = "INSERT INTO reservations (name, email, phone, guests, date, time, special_requests)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssisss", $name, $email, $phone, $guests, $date, $time, $special_requests);

    if ($stmt->execute()) {
        echo "✅ Reservation successful!";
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
  <br><b><title>Table & Decoration Selection</title></b></br>
  <link rel="stylesheet" href="style.css">
  <style>
    .grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding: 20px;
      justify-content: center;
    }
    .card {
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 20px;
      width: 250px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      background-color: aliceblue;
    }
    .card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 8px;
    }
    .card h3 {
      margin: 10px 0;
      color: #222;
    }
  </style>
</head>
<body style="background:url('./assets/rs1.jpg') no-repeat center center/cover;">
  <br><h2 style="text-align:center; margin-top:20px;">Choose Your Table & Decoration Style</h2></br>
  <div class="grid" style="background-color:lightslategrey;">
    <div class="card">
      <h3>Classic Couple Table</h3>
      <p>Ideal for romantic dinners. Soft lighting, 2 chairs.</p><br>
     <br><img src="./assets/couple1.jpg" alt="Table Style 1">
      <h4 style="color:brown">CODE:CCT12</h4><br>
      <h4>Reserve Now</h4>
      </div>
        <div class="card">
      <h3>Classic Couple Table</h3>
      <p>Ideal for romantic dinners. Soft lighting, 2 chairs.</p><br>
      <br><img src="./assets/couple2.jpg" alt="Table Style 2">
      <h4 style="color:brown">CODE:CCT13</h4><br>
      <h4>Reserve Now</h4>
      </div>
    <div class="card">
       <h3>Family Booth</h3>
      <p>Perfect for families. Comfort seats up to 6 people.</p><br>
      <br><img src="./assets/family_booth1.jpg" alt="Table Style 3">
      <h4 style="color:brown">CODE:FB31</h4><br>
      <h4>Reserve Now</h4>
    </div>
    <div class="card">
       <h3>Family Booth</h3>
      <p>Perfect for families. Comfort seats up to 6 people.</p><br>
      <br><img src="./assets/family2.jpg" alt="Table Style 4">
      <h4 style="color:brown">CODE:FB32</h4><br>
      <h4>Reserve Now</h4>
    </div>
    <div class="card">
      <h3>Outdoor Patio</h3>
      <p>Open-air view with plants & lights. Relaxing vibes.</p><br>
      <br><img src="./assets/outdoor1.png" alt="Table Style 5">
      <h4 style="color:brown">CODE:OTD211</h4><br>
      <h4>Reserve Now</h4>
    </div>
    <div class="card">
      <h3>Outdoor Patio</h3>
      <p>Open-air view with plants & lights. Relaxing vibes.</p><br>
     <br> <img src="./assets/outdoor3.jpg" alt="Table Style 7">
      <h4 style="color:brown">CODE:OTD213</h4><br>
      <h4>Reserve Now</h4>
    </div>
    <div class="card">
      <h3>Birthday Setup</h3>
      <p>Decorated with balloons, candles & celebration theme.</p><br>
      <br><img src="./assets/bd1.jpg" alt="Decor 1">
      <h4 style="color:brown">CODE:BD311</h4><br>
      <h4>Reserve Now</h4>
    </div>
    <div class="card">
      <h3>Birthday Setup</h3>
      <p>Decorated with balloons, candles & celebration theme.</p><br>
      <br><img src="./assets/bd2.jpg" alt="Decor 2">
      <h4 style="color:brown">CODE:BD312</h4><br>
      <h4>Reserve Now</h4>
    </div>
    <div class="card">
      <h3>Minimal Elegant</h3>
      <p>Modern flower vases, candles, clean design for formals.</p><br>
      <img src="./assets/elegant.jpg" alt="Decor 2">
      <h4 style="color:brown">CODE:EG11</h4><br>
      <h4>Reserve Now</h4>
    </div>
  <div class="card">
      <h3>Minimal Elegant</h3>
      <p>Modern flower vases, candles, clean design for formals.</p><br>
      <img src="./assets/elegant2.jpg" alt="Decor 2">
      <h4 style="color:brown">CODE:EG22</h4><br>
      <h4>Reserve Now</h4>
    </div>
  </div>
  <form method="POST" action="reservation.php">
    <h2 style="color: aliceblue;text-align:center">Make a Reservation</h2><br>
    <input type="text" name="name" placeholder="Your Name" required />
    <input type="email" name="email" placeholder="Your Email" required />
    <input type="text" name="phone" placeholder="Phone" required />
    <input type="number" name="guests" placeholder="Guests" required />
    <input type="date" name="date" required />
    <input type="time" name="time" required />
    <textarea name="requests" placeholder="Special Requests"></textarea>
    <button type="submit" style="background-color:burlywood; color:#222">RESERVE</button>
  </form>
</body>
</html>
