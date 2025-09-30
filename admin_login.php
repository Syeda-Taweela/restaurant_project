<?php
// admin.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';

// Fetch orders
$order_sql = "SELECT * FROM orders ORDER BY order_date DESC";
$order_result = $conn->query($order_sql);

// Fetch reservations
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
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 40px;
    }
    table, th, td {
      border: 1px solid #ccc;
    }
    th, td {
      padding: 10px;
      text-align: left;
    }
    h2 {
      margin-top: 40px;
      color: #f9a826;
    }
  </style>
</head>
<body>

  <h1>📊 Admin Dashboard</h1>

  <h2>Reservations</h2>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Guests</th><th>Date</th><th>Time</th><th>Requests</th>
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
    </tr>
    <?php endwhile; ?>
  </table>

  <h2>Orders</h2>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Phone</th><th>Item</th><th>Quantity</th><th>Order Date</th>
    </tr>
    <?php while($row = $order_result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['phone'] ?></td>
      <td><?= $row['item'] ?></td>
      <td><?= $row['quantity'] ?></td>
      <td><?= $row['order_date'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

</body>
</html>
