<?php
// menu_admin.php – Admin panel for managing menu items
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit();
}

// Add new menu item
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])) {
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = floatval($_POST['price']);
  $conn->query("INSERT INTO menu_items (name, description, price) VALUES ('$name', '$description', $price)");
}

// Delete item
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM menu_items WHERE id = $id");
  header("Location: menu_admin.php");
  exit();
}

// Fetch items
$items = $conn->query("SELECT * FROM menu_items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Menu Admin</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    form, table { margin-bottom: 30px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 10px; }
    th { background-color: #f9a826; color: white; }
  </style>
</head>
<body>
  <h1>🍽️ Menu Management</h1>
  <form method="POST">
    <h3>Add New Menu Item</h3>
    <input type="text" name="name" placeholder="Item Name" required>
    <input type="text" name="description" placeholder="Description">
    <input type="number" name="price" step="0.01" placeholder="Price (e.g. 120.00)" required>
    <button type="submit" name="add_item">Add Item</button>
  </form>

  <h3>All Menu Items</h3>
  <table>
    <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Action</th></tr>
    <?php while ($item = $items->fetch_assoc()): ?>
    <tr>
      <td><?= $item['id'] ?></td>
      <td><?= $item['name'] ?></td>
      <td><?= $item['description'] ?></td>
      <td>TK <?= $item['price'] ?></td>
      <td><a href="menu_admin.php?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this item?');">❌ Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
