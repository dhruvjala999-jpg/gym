<?php
header('Content-Type: application/json');

include("connection.php");

// Get total users
$totalUsers = $conn->query("SELECT COUNT(*) AS count FROM registration")->fetch_assoc()['count'];

// Get total messages
$totalMessages = $conn->query("SELECT COUNT(*) AS count FROM contact_messages")->fetch_assoc()['count'];

// Get latest 10 orders
$orders = [];
$orderQuery = $conn->query("SELECT id, fullname, email, address, payment_method, created_at FROM orders ORDER BY created_at DESC LIMIT 10");
while ($row = $orderQuery->fetch_assoc()) {
    $orders[] = $row;
}

echo json_encode([
    "totalUsers" => $totalUsers,
    "totalMessages" => $totalMessages,
    "orders" => $orders
]);

$conn->close();
?>
