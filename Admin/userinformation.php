<?php
include("connection.php");

// Fetch all users only from registration table
$sql = "SELECT * FROM registration ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Information</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { font-weight: bold; }
    .sidebar { background: #343a40; min-height: 100vh; color: white; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
    .sidebar a:hover { background: #495057; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <span class="navbar-brand">Admin Panel - User Information</span>
      <button id="logoutBtn" class="btn btn-outline-light">Logout</button>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar p-0">
        <a href="index.php">🏠 Dashboard</a>
        <a href="productselling.php">📦 Orders</a>
        <a href="Usermessages.php">📩 Messages</a>
        <a href="productdetails.php">💊 Supplements</a>
        <a href="clientinformation.php">👥 Client Information</a>
        <a href="userinformation.php" class="active">👤 User Information</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <h2 class="mb-4">Registered Users</h2>
        <div class="card">
          <div class="card-header">
            <h5>Total Users: <?php echo $result->num_rows; ?></h5>
          </div>
          <div class="card-body">
            <?php if ($result->num_rows > 0): ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Full Name</th>
                      <th>Email</th>
                      <th>Gender</th>
                      <th>Country</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['country']); ?></td>
                        <td>
                          <button class="btn btn-info btn-sm" onclick="viewUser(<?php echo $row['id']; ?>)">View</button>
                          <button class="btn btn-warning btn-sm" onclick="editUser(<?php echo $row['id']; ?>)">Edit</button>
                          <button class="btn btn-danger btn-sm" onclick="deleteUser(<?php echo $row['id']; ?>)">Delete</button>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-center text-muted">No registered users found.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- User Details Modal -->
  <div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">User Details</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById("logoutBtn").addEventListener("click", () => {
      alert("Logged out successfully!");
      window.location.href = "adminlogin.php";
    });

    function viewUser(userId) {
      fetch("fetch_user.php?id=" + userId)
        .then(res => res.text())
        .then(data => {
          document.getElementById("modalBody").innerHTML = data;
          new bootstrap.Modal(document.getElementById("userModal")).show();
        });
    }

    function editUser(userId) {
  fetch("update_user.php?id=" + userId)
    .then(res => res.text())
    .then(data => {
      document.getElementById("modalBody").innerHTML = data;
      const modal = new bootstrap.Modal(document.getElementById("userModal"));
      modal.show();

      // Attach submit event for AJAX update
      setTimeout(() => {
        const form = document.getElementById("updateForm");
        if (form) {
          form.addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(form);

            fetch(form.action, { method: "POST", body: formData })
              .then(res => res.json())
              .then(result => {
                if (result.status === "success") {
                  alert(result.message);
                  modal.hide();
                  location.reload();
                } else {
                  alert(result.message);
                }
              });
          });
        }
      }, 200);
    });
}


    function deleteUser(userId) {
      if (!confirm("Are you sure you want to delete this user?")) return;
      fetch("delete_user.php?id=" + userId)
        .then(res => res.text())
        .then(data => {
          alert(data);
          location.reload();
        });
    }
  </script>
</body>
</html>
