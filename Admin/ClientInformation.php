<?php
include("connection.php");

// Fetch all clients
$sql = "SELECT * FROM registration ORDER BY id DESC";
$clients = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Client Information</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { font-weight: bold; }
    .sidebar { background: #343a40; min-height: 100vh; color: white; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
    .sidebar a:hover { background: #495057; }
    .badge { text-transform: capitalize; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <span class="navbar-brand">Admin Panel - Clients</span>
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
        <a href="clientinformation.php" class="active">👥 Client Information</a>
        <a href="userinformation.php">👤 User Information</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2>Client Information</h2>
        </div>
        <div class="card">
          <div class="card-header">
            <h5>Clients (<?php echo $clients->num_rows; ?>)</h5>
          </div>
          <div class="card-body">
            <?php if ($clients->num_rows > 0): ?>
              <div class="table-responsive">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Gender</th>
                      <th>Country</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while($row = $clients->fetch_assoc()): ?>
                      <tr id="client-<?php echo $row['id']; ?>">
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['gender']); ?></td>
                        <td><?php echo htmlspecialchars($row['country']); ?></td>
                        <td>
                          <button class="btn btn-info btn-sm" onclick="viewClient(<?php echo $row['id']; ?>)">View</button>
                          <button class="btn btn-warning btn-sm" onclick="editClient(<?php echo $row['id']; ?>)">Edit</button>
                          <button class="btn btn-danger btn-sm" onclick="deleteClient(<?php echo $row['id']; ?>)">Delete</button>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-muted text-center">No clients found.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Client Modal -->
  <div class="modal fade" id="clientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Client Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
    // Logout Button
    document.getElementById("logoutBtn").addEventListener("click", () => {
      alert("Logged out successfully!");
      window.location.href = "adminlogin.php";
    });

    // View Client
    function viewClient(id) {
      fetch("fetch_client.php?id=" + id)
        .then(res => res.text())
        .then(data => {
          document.getElementById("modalBody").innerHTML = data;
          new bootstrap.Modal(document.getElementById("clientModal")).show();
        });
    }

    // Edit Client
    function editClient(id) {
      fetch("update_client.php?id=" + id)
        .then(res => res.text())
        .then(data => {
          document.getElementById("modalBody").innerHTML = data;
          const modal = new bootstrap.Modal(document.getElementById("clientModal"));
          modal.show();

          // Attach submit handler for AJAX update
          setTimeout(() => {
            const form = document.getElementById("updateClientForm");
            if (form) {
              form.addEventListener("submit", function(e) {
                e.preventDefault();
                const formData = new FormData(form);

                fetch(form.action, { method: "POST", body: formData })
                  .then(res => res.json())
                  .then(result => {
                    alert(result.message);
                    if (result.status === "success") {
                      modal.hide();
                      location.reload();
                    }
                  });
              });
            }
          }, 200);
        });
    }

    // Delete Client
    function deleteClient(id) {
      if (!confirm("Are you sure you want to delete this client?")) return;

      fetch("delete_client.php?id=" + id)
        .then(res => res.json())
        .then(result => {
          alert(result.message);
          if (result.status === "success") {
            document.getElementById("client-" + id).remove();
          }
        });
    }
  </script>
</body>
</html>
