<?php
include("connection.php");

$table = $_GET['table'] ?? '';
$id = intval($_GET['id'] ?? 0);

// Define allowed tables and fields
$allowedTables = [
    'orders' => ['fullname', 'email', 'address', 'payment_method'],
    'registration' => ['full_name', 'email', 'gender', 'country'],
    'messages' => ['name', 'email', 'message'],
    'supplements' => ['name', 'price', 'description', 'details']
];

if(!array_key_exists($table, $allowedTables) || $id <= 0){
    echo "Invalid request!";
    exit;
}

// Collect only allowed fields
$fields = $allowedTables[$table];
$set = [];
$params = [];
$types = '';

foreach($fields as $field){
    if(isset($_POST[$field])){
        $set[] = "$field = ?";
        $params[] = $_POST[$field];
        $types .= 's'; // all are strings, you can modify for numbers
    }
}

if(empty($set)){
    echo "No data to update!";
    exit;
}

// Prepare statement
$sql = "UPDATE $table SET ".implode(", ", $set)." WHERE id = ?";
$params[] = $id;
$types .= 'i';

$stmt = $conn->prepare($sql);
if(!$stmt){
    echo "Prepare failed: ".$conn->error;
    exit;
}

// Bind params dynamically
$stmt->bind_param($types, ...$params);

if($stmt->execute()){
    echo "Record updated successfully!";
} else {
    echo "Failed to update: ".$stmt->error;
}

$stmt->close();
$conn->close();
?>
