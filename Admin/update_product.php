<?php
include("connection.php");

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$id = intval($_GET['id']);

// Fetch product for form display (GET request)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT * FROM supplements WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if (!$product) {
        echo "<p class='text-danger'>Product not found!</p>";
        exit;
    }

    // Output HTML form
    ?>
    <form id="updateProductForm" action="update_product.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="productName" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price ($)</label>
            <input type="number" name="productPrice" class="form-control" value="<?= $product['price'] ?>" min="0" step="0.01" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="productDescription" class="form-control" rows="2" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Details</label>
            <textarea name="productDetails" class="form-control" rows="3"><?= htmlspecialchars($product['details']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="<?= $product['image'] ?>" style="width:80px;height:80px;object-fit:cover;margin-bottom:5px;">
        </div>
        <div class="mb-3">
            <label class="form-label">Change Image</label>
            <input type="file" name="productImage" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
    <?php
    exit;
}

// Handle form submission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['productName'];
    $price = $_POST['productPrice'];
    $description = $_POST['productDescription'];
    $details = $_POST['productDetails'];

    // Check if new image uploaded
    $imagePath = null;
    if (!empty($_FILES['productImage']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

        $imagePath = $targetDir . basename($_FILES["productImage"]["name"]);
        if (!move_uploaded_file($_FILES["productImage"]["tmp_name"], $imagePath)) {
            echo json_encode(['status'=>'error', 'message'=>'Failed to upload image']);
            exit;
        }
    }

    // Build query
    if ($imagePath) {
        $stmt = $conn->prepare("UPDATE supplements SET name=?, price=?, description=?, details=?, image=? WHERE id=?");
        $stmt->bind_param("sdsssi", $name, $price, $description, $details, $imagePath, $id);
    } else {
        $stmt = $conn->prepare("UPDATE supplements SET name=?, price=?, description=?, details=? WHERE id=?");
        $stmt->bind_param("sdssi", $name, $price, $description, $details, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(['status'=>'success', 'message'=>'Product updated successfully']);
    } else {
        echo json_encode(['status'=>'error', 'message'=>'Error updating product: '.$stmt->error]);
    }

    $stmt->close();
}
?>

