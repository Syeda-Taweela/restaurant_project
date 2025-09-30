<?php
// admin.php (with login + delete)
session_start();
include 'db_connect.php';

// Admin login check
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Delete reservation
if (isset($_GET['delete_reservation'])) {
    $id = intval($_GET['delete_reservation']);
    $conn->query("DELETE FROM reservations WHERE id = $id");
    header("Location: admin.php");
    exit();
}

// Delete order
if (isset($_GET['delete_order'])) {
    $id = intval($_GET['delete_order']);
    $conn->query("DELETE FROM orders WHERE id = $id");
    header("Location: admin.php");
    exit();
}

$order_sql = "SELECT * FROM orders ORDER BY order_date DESC";
$order_result = $conn->query($order_sql);

$reservation_sql = "SELECT * FROM reservations ORDER BY reservation_date DESC";
$reservation_result = $conn->query($reservation_sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body { padding: 20px; }
    table {
      width: 100%; border-collapse: collapse; margin-bottom: 40px;
    }
    th, td {
      border: 1px solid #ccc; padding: 10px; text-align: left;
    }
    h2 { margin-top: 40px; color: #f9a826; }
    a.delete { color: red; font-weight: bold; }
  </style>
</head>
<body>

  <h1>📊 Admin Dashboard</h1>
  <p><a href="logout.php">Logout</a></p>

  <h2>Reservations</h2>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Guests</th><th>Date</th><th>Time</th><th>Requests</th><th>Action</th>
    </tr>
    <?php while($row = $reservation_result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['phone'] ?></td>
      <td><?= $row['guests'] ?></td>
      <td><?= $row['date'] ?></td>
      <td><?= $row['time'] ?></td>
      <td><?= $row['special_requests'] ?></td>
      <td><a class="delete" href="admin.php?delete_reservation=<?= $row['id'] ?>" onclick="return confirm('Delete this reservation?');">🗑️ Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h2>Orders</h2>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Phone</th><th>Item</th><th>Quantity</th><th>Order Date</th><th>Action</th>
    </tr>
    <?php while($row = $order_result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['phone'] ?></td>
      <td><?= $row['item'] ?></td>
      <td><?= $row['quantity'] ?></td>
      <td><?= $row['order_date'] ?></td>
      <td><a class="delete" href="admin.php?delete_order=<?= $row['id'] ?>" onclick="return confirm('Delete this order?');">🗑️ Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>

</body>
</html>
