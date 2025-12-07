<?php
include("connection.php");

if (!isset($_GET['id'])) {
    echo "<p>Invalid request.</p>";
    exit;
}

$id = intval($_GET['id']);

// Fetch client info
$client_sql = "SELECT * FROM registration WHERE id = $id";
$client = $conn->query($client_sql)->fetch_assoc();

if (!$client) {
    echo "<p>Client not found.</p>";
    exit;
}

// Fetch client orders
$order_sql = "SELECT o.*, s.name AS product_name 
              FROM orders o 
              LEFT JOIN supplements s ON o.product_id = s.id 
              WHERE o.email = '".$conn->real_escape_string($client['email'])."'";
$orders = $conn->query($order_sql);
?>

<h5>Client Details</h5>
<p><strong>Name:</strong> <?php echo htmlspecialchars($client['full_name']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
<p><strong>Gender:</strong> <?php echo htmlspecialchars($client['gender']); ?></p>
<p><strong>Country:</strong> <?php echo htmlspecialchars($client['country']); ?></p>

<hr>
<h5>Order History</h5>
<?php if ($orders->num_rows > 0): ?>
  <div class="table-responsive">
    <table class="table table-striped table-sm">
      <thead>
        <tr>
          <th>Product</th>
          <th>Address</th>
          <th>Payment</th>
          <th>Order Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while($o = $orders->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($o['product_name']); ?></td>
            <td><?php echo htmlspecialchars($o['address']); ?></td>
            <td><?php echo htmlspecialchars($o['payment_method']); ?></td>
            <td><?php echo htmlspecialchars($o['created_at']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <p>No orders found for this client.</p>
<?php endif; ?>
