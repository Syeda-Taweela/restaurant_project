<?php
// admin_analytics.php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin_login.php");
  exit();
}

// Get total orders by day
$order_data = [];
$sql = "SELECT DATE(order_date) as date, COUNT(*) as total FROM orders GROUP BY DATE(order_date)";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
  $order_data[] = [$row['date'], (int)$row['total']];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Analytics</title>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ['Date', 'Orders'],
        <?php
          foreach ($order_data as $row) {
            echo "['" . $row[0] . "', " . $row[1] . "],";
          }
        ?>
      ]);

      var options = {
        title: 'Daily Orders',
        curveType: 'function',
        legend: { position: 'bottom' }
      };

      var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));
      chart.draw(data, options);
    }
  </script>
</head>
<body>
  <h2>📊 Admin Analytics Dashboard</h2>
  <div id="curve_chart" style="width: 100%; height: 500px"></div>
</body>
</html>
