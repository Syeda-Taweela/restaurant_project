<?php
// inventory_admin.php – Inventory Management Panel
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit();
}

// Add item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_inventory'])) {
  $item = $_POST['item'];
  $qty = intval($_POST['quantity']);
  $conn->query("INSERT INTO inventory (item_name, quantity) VALUES ('$item', $qty)");
}

// Delete item
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM inventory WHERE id = $id");
  header("Location: inventory_admin.php");
  exit();
}

// Inventory list
$items = $conn->query("SELECT * FROM inventory ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Inventory Management</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; }
    th { background-color: #222; color: white; }
  </style>
</head>
<body>
  <h1>📦 Inventory Management</h1>

  <form method="POST">
    <input type="text" name="item" placeholder="Item name" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit" name="add_inventory">Add Item</button>
  </form>

  <h3>Inventory List</h3>
  <table>
    <tr><th>ID</th><th>Item</th><th>Quantity</th><th>Action</th></tr>
    <?php while ($row = $items->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['item_name'] ?></td>
      <td><?= $row['quantity'] ?></td>
      <td><a href="inventory_admin.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this item?');">❌ Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
