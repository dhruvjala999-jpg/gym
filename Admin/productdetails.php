<?php
include("connection.php");

// Handle Product Submission (Add)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addProduct'])) {
    $name = $_POST['productName'];
    $price = $_POST['productPrice'];
    $description = $_POST['productDescription'];
    $details = $_POST['productDetails'];

    // Image Upload
    $imagePath = "";
    if (!empty($_FILES['productImage']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
        $imagePath = $targetDir . basename($_FILES["productImage"]["name"]);
        move_uploaded_file($_FILES["productImage"]["tmp_name"], $imagePath);
    }

    $stmt = $conn->prepare("INSERT INTO supplements (name, price, image, description, details) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $name, $price, $imagePath, $description, $details);
    $stmt->execute();
    $stmt->close();

    header("Location: productdetails.php");
    exit;
}

// Fetch Products
$result = $conn->query("SELECT * FROM supplements ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Supplements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; }
.navbar-brand { font-weight: bold; font-size: 1.4rem; }
.sidebar { background: #343a40; min-height: 100vh; color: white; }
.sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
.sidebar a:hover, .sidebar a.active { background: #495057; }
img.preview { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">Admin Panel - Supplements</span>
    <a href="adminlogin.php" class="btn btn-outline-light">Logout</a>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar p-0">
      <a href="index.php">🏠 Dashboard</a>
      <a href="productselling.php">📦 Orders</a>
      <a href="Usermessages.php">📩 Messages</a>
      <a class="active" href="productdetails.php">💊 Supplements</a>
      <a href="clientinformation.php">👥 Client Information</a>
      <a href="userinformation.php">👤 User Information</a>
    </div>

    <div class="col-md-10 p-4">
      <!-- Add Product Form -->
      <div class="card mb-4">
        <div class="card-header bg-primary text-white"><h4>Add Product</h4></div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Product Name</label>
              <input type="text" class="form-control" name="productName" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Price ($)</label>
              <input type="number" class="form-control" name="productPrice" min="0" step="0.01" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="productDescription" rows="2" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Details</label>
              <textarea class="form-control" name="productDetails" rows="3"></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Image</label>
              <input type="file" class="form-control" name="productImage" accept="image/*" required>
            </div>
            <button type="submit" name="addProduct" class="btn btn-success">Add Product</button>
          </form>
        </div>
      </div>

      <!-- Product Table -->
      <div class="card">
        <div class="card-header bg-secondary text-white"><h4>Supplement List</h4></div>
        <div class="card-body">
          <?php if ($result->num_rows > 0): ?>
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Image</th>
                  <th>Name</th>
                  <th>Price ($)</th>
                  <th>Description</th>
                  <th>Details</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr id="product-<?= $row['id'] ?>">
                  <td><?= $row['id'] ?></td>
                  <td><img src="<?= $row['image'] ?>" class="preview"></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= number_format($row['price'], 2) ?></td>
                  <td><?= htmlspecialchars($row['description']) ?></td>
                  <td><?= htmlspecialchars($row['details']) ?></td>
                  <td>
                    <button class="btn btn-warning btn-sm" onclick="editProduct(<?= $row['id'] ?>)">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?= $row['id'] ?>)">Delete</button>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <?php else: ?>
            <p class="text-muted text-center">No supplements found.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="productModalBody"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editProduct(id) {
  fetch("update_product.php?id=" + id)
    .then(res => res.text())
    .then(html => {
      document.getElementById("productModalBody").innerHTML = html;

      const modal = new bootstrap.Modal(document.getElementById("productModal"));
      modal.show();

      const form = document.getElementById("updateProductForm");
      form.addEventListener("submit", function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        fetch(form.action, { method: "POST", body: formData })
          .then(res => res.json())
          .then(data => {
            alert(data.message);
            if(data.status === "success") location.reload();
          });
      });
    });
}

function deleteProduct(id) {
  if(!confirm("Delete this product?")) return;
  fetch("delete_product.php?id=" + id)
    .then(res => res.json())
    .then(result => {
      alert(result.message);
      if(result.status === "success") document.getElementById("product-" + id).remove();
    });
}
</script>

</body>
</html>
