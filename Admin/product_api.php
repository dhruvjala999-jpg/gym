<?php
include("connection.php");

$action = $_GET['action'] ?? '';

if ($action === 'read') {
    $res = $conn->query("SELECT * FROM supplements ORDER BY id DESC");
    $products = [];
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
    echo json_encode($products);
}

if ($action === 'get') {
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM supplements WHERE id=$id");
    echo json_encode($res->fetch_assoc());
}

if ($action === 'save') {
    $id = $_POST['id'] ?? '';
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);
    $description = $conn->real_escape_string($_POST['description']);
    $details = $conn->real_escape_string($_POST['details']);

    // Handle Image Upload
    $imagePath = '';
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $target = "uploads/" . $imageName;
        if (!is_dir('uploads')) mkdir('uploads');
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $imagePath = $target;
    }

    if ($id) {
        // Update
        if ($imagePath) {
            $sql = "UPDATE supplements SET name='$name', price=$price, description='$description', details='$details', image='$imagePath' WHERE id=$id";
        } else {
            $sql = "UPDATE supplements SET name='$name', price=$price, description='$description', details='$details' WHERE id=$id";
        }
        echo $conn->query($sql) ? "Product updated" : "Error: " . $conn->error;
    } else {
        // Insert
        $sql = "INSERT INTO supplements (name, price, image, description, details) VALUES ('$name', $price, '$imagePath', '$description', '$details')";
        echo $conn->query($sql) ? "Product added" : "Error: " . $conn->error;
    }
}

if ($action === 'delete') {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM supplements WHERE id=$id";
    echo $conn->query($sql) ? "Product deleted" : "Error: " . $conn->error;
}
?>
