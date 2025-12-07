<?php
include("connection.php");

// Handle message delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM contact_messages WHERE id=$id");
    header("Location: Usermessages.php");
    exit;
}

// Fetch messages
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Messages</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { font-weight: bold; }
    .sidebar { background: #343a40; min-height: 100vh; color: white; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
    .sidebar a:hover { background: #495057; }
    .message-preview { max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <span class="navbar-brand">Admin Panel - Messages</span>
      <a href="adminlogin.php" class="btn btn-outline-light">Logout</a>
    </div>
  </nav>

  <div class="container-fluid py-4">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar p-0">
        <a href="index.php">🏠 Dashboard</a>
        <a href="productselling.php">📦 Orders</a>
        <a class="active" href="Usermessages.php">📩 Messages</a>
        <a href="productdetails.php">💊 Supplements</a>
        <a href="clientinformation.php">👥 Client Information</a>
        <a href="userinformation.php">👤 User Information</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2>User Messages</h2>
          <span class="badge bg-danger fs-6"><?= $messages->num_rows ?> messages</span>
        </div>

        <!-- Messages Table -->
        <div class="card">
          <div class="card-header">
            <h5>All Messages (<?= $messages->num_rows ?>)</h5>
          </div>
          <div class="card-body">
            <?php if ($messages->num_rows > 0): ?>
            <div class="table-responsive">
              <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($msg = $messages->fetch_assoc()): ?>
                  <tr>
                    <td><?= $msg['id'] ?></td>
                    <td><?= htmlspecialchars($msg['created_at']) ?></td>
                    <td><?= htmlspecialchars($msg['name']) ?></td>
                    <td><?= htmlspecialchars($msg['email']) ?></td>
                    <td><?= htmlspecialchars($msg['subject']) ?></td>
                    <td class="message-preview"><?= htmlspecialchars($msg['message']) ?></td>
                    <td>
                      <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#messageModal<?= $msg['id'] ?>">View</button>
                      <a href="?delete=<?= $msg['id'] ?>" onclick="return confirm('Delete this message?')" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                  </tr>

                  <!-- Message Modal -->
                  <div class="modal fade" id="messageModal<?= $msg['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Message from <?= htmlspecialchars($msg['name']) ?></h5>
                          <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <p><strong>Email:</strong> <?= htmlspecialchars($msg['email']) ?></p>
                          <p><strong>Date:</strong> <?= htmlspecialchars($msg['created_at']) ?></p>
                          <p><strong>Subject:</strong> <?= htmlspecialchars($msg['subject']) ?></p>
                          <div class="border p-3 rounded"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                        </div>
                        <div class="modal-footer">
                          <a href="mailto:<?= htmlspecialchars($msg['email']) ?>?subject=Re: <?= urlencode($msg['subject']) ?>" class="btn btn-primary">Reply via Email</a>
                          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
            <?php else: ?>
              <p class="text-muted text-center">No messages found.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
