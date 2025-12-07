<?php
include("connection.php");

// Fetch orders
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    .navbar-brand { font-weight: bold; font-size: 1.4rem; }
    .sidebar { background: #343a40; min-height: 100vh; color: white; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
    .sidebar a:hover, .sidebar a.active { background: #495057; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <span class="navbar-brand">Admin Panel</span>
      <button id="logoutBtn" class="btn btn-outline-light">Logout</button>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar p-0">
        <a href="index.php">🏠 Dashboard</a>
        <a href="productselling.php" class="active">📦 Orders</a>
        <a href="Usermessages.php">📩 Messages</a>
        <a href="productdetails.php">💊 Supplements</a>
        <a href="clientinformation.php">👥 Client Information</a>
        <a href="userinformation.php">👤 User Information</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h3 class="mb-4">📦 Order Details</h3>

        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Payment Method</th>
                <th>Product ID</th>
                <th>Order Date</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= htmlspecialchars($row['payment_method']) ?></td>
                <td><?= htmlspecialchars($row['product_id']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
          <div class="alert alert-info text-center">No orders found.</div>
        <?php endif; ?>

      </div>
    </div>
  </div>

  <script>
    document.getElementById('logoutBtn').addEventListener('click', () => {
      alert('Logged out!');
      window.location.href = 'adminlogin.php';
    });
  </script>

</body>
</html>

<?php $conn->close(); ?>
