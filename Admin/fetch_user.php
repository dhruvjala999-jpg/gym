<?php
include("connection.php");

if (!isset($_GET['id'])) {
    echo "<p>Invalid request.</p>";
    exit;
}

$id = intval($_GET['id']);

// Get user info
$user_sql = "SELECT * FROM registration WHERE id = $id";
$user = $conn->query($user_sql)->fetch_assoc();

if (!$user) {
    echo "<p>User not found.</p>";
    exit;
}


?>

<h5>User Information</h5>
<ul>
  <li><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></li>
  <li><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
  <li><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></li>
  <li><strong>Country:</strong> <?php echo htmlspecialchars($user['country']); ?></li>
</ul>

<hr>
