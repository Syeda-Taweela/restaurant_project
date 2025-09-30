<?php
session_start();
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_POST['add_to_cart'])) {
  $item = $_POST['item'];
  $price = floatval($_POST['price']);
  $_SESSION['cart'][] = ['item' => $item, 'price' => $price];
  header("Location: menu_cart.php");
  exit();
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
  <title>Menu with Cart</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .menu-item { border: 1px solid #ccc; padding: 20px; border-radius: 10px; width: 250px; margin: 10px; text-align: center; }
    .menu-grid { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; padding: 20px; }
    form button { margin-top: 10px; padding: 8px 16px; background:burlywood; border: none; color: #222; cursor: pointer; }
  </style>
</head>
<body style="background:url('./assets/menu2.jpg') no-repeat center center/cover;">
  <h2 style="text-align:center;color:antiquewhite"><b>🍽️ Add Items to Cart</b></h2>
  <div class="menu-grid">
    <?php
    // Sample menu array
    $menu = [
      ['item' => 'Plain Rice', 'price' => 40],
      ['item' => 'Mezbani Beef', 'price' => 425],
      ['item' => 'Kala Bhuna Set', 'price' => 475],
      ['item' => 'Moong dal[1:1]', 'price' => 60],
      ['item' => 'Cheese Burger', 'price' => 425],
       ['item' => 'Margherita Pizza', 'price' => 1100],
      ['item' => 'Veggie Pasta', 'price' => 370],
      ['item' => 'Basmati kacci-[1:1]', 'price' => 320],
      ['item' => 'Basmati kacci-[1:2]', 'price' => 590],
      ['item' => 'Basmati kacci:Family combo-[1:4]', 'price' => 1090],
      ['item' => 'chicken biryani', 'price' => 160],
      ['item' => 'Egg Gravy', 'price' => 170],
      ['item' => 'Beef biryani-[half]', 'price' => 130],
      ['item' => 'Beef biryani-[full]', 'price' => 190],
      ['item' => 'Kluai Buat Chi', 'price' => 390],
      ['item' => 'Mango Sticky Rice', 'price'=> 400],
      ['item' => 'Tom Kha Gai', 'price' =>  550],
      ['item' => 'Kaeng Kari–Yellow Curry', 'price' => 470],
      ['item' => 'Pad-Thai', 'price' => 380],
      ['item' => 'Som Tam', 'price' => 260],
      ['item' => 'Tempura', 'price' => 180],
      ['item' => 'Donburi', 'price' => 300],
      ['item' => 'Tamagoyaki', 'price' => 290],
      ['item' => 'Kung Pao Chicken', 'price' => 280],
      ['item' => 'Dim sum', 'price' => 210],
      ['item' => 'Dumplings', 'price' => 180 ],
      ['item' => 'chow mein-[1:1]', 'price' => 240],
      ['item' => 'chow mein-[1:2]', 'price' => 240],
      ['item' => 'chow mein-[1:4]', 'price' => 240],
      ['item' => 'Wonton Soup', 'price' => 180],
      ['item' => 'Vegetable fried rice-[1:1]', 'price' => 120],
      ['item' => 'Vegetable fried rice-[1:2]', 'price' => 230],
      ['item' => 'Vegetable fried rice-[1:4]', 'price' => 470],
       ['item' => 'Egg fried rice-[1:1]', 'price' => 100],
       ['item' => 'Egg fried rice-[1:2]', 'price' => 180],
       ['item' => 'Egg fried rice-[1:4]', 'price' => 380]
    ];
    foreach ($menu as $dish): ?>
      <div class="menu-item">
        <h3 style="color: aliceblue;"><?= $dish['item'] ?></h3>
        <p style="color:darkgrey;">TK <?= $dish['price'] ?></p>
        <form method="POST">
          <input type="hidden" name="item" value="<?= $dish['item'] ?>">
          <input type="hidden" name="price" value="<?= $dish['price'] ?>">
          <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;">
    <a href="cart.php" style="background:#222;padding:10px 20px;color:burlywood;text-decoration:none;border-radius:5px;"><b>View Cart 🛒</b></a>
  </div>
</body>
</html>
