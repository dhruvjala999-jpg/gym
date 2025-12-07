<?php
include("connection.php");

if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit;
}

$id = intval($_GET['id']);
$sql = "DELETE FROM registration WHERE id = $id";

if ($conn->query($sql)) {
    echo "User deleted successfully.";
} else {
    echo "Error deleting user: " . $conn->error;
}
?>
