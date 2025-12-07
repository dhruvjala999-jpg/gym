<?php
include("connection.php");

$table = $_GET['table'] ?? '';
$id = intval($_GET['id'] ?? 0);
$allowed = ['orders','registration','messages','supplements'];

if(!in_array($table,$allowed) || $id<=0){
    echo "Invalid request!";
    exit;
}

$stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
$stmt->bind_param("i",$id);
if($stmt->execute()) echo "Deleted successfully!";
else echo "Failed to delete!";
$stmt->close();
$conn->close();
?>
