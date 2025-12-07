<?php
include("connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.sidebar { background: #343a40; min-height: 100vh; color: white; }
.sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
.sidebar a:hover { background: #495057; }
.table-responsive { margin-top: 1rem; }
.navbar-brand { font-weight: bold; }
.badge { text-transform: capitalize; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
  <span class="navbar-brand">Admin Panel</span>
  <button id="logoutBtn" class="btn btn-outline-light">Logout</button>
</div>
</nav>

<div class="container-fluid">
<div class="row">
  <!-- Sidebar -->
  <div class="col-md-2 sidebar p-0">
    <a href="admin.php">🏠 Dashboard</a>
    <a href="productselling.php">📦 Orders</a>
    <a href="Usermessages.php">📩 Messages</a>
    <a href="productdetails.php">💊 Supplements</a>
    <a href="clientinformation.php">👥 Clients</a>
    <a href="userinformation.php">👤 Users</a>
  </div>

  <!-- Main Content -->
  <div class="col-md-10 p-4">
    <h2 class="mb-4">Admin Dashboard</h2>

    <!-- Stats -->
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card text-center bg-primary text-white">
          <div class="card-body">
            <h3 id="totalUsers">0</h3>
            <p>Total Users</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center bg-info text-white">
          <div class="card-body">
            <h3 id="totalMessages">0</h3>
            <p>Total Messages</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
      <div class="card-header">
        <h5>Recent Orders</h5>
      </div>
      <div class="card-body">
        <div id="ordersContainer" class="table-responsive"><p class="text-muted">Loading...</p></div>
      </div>
    </div>
  </div>
</div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Record</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="editModalBody"></div>
    </div>
  </div>
</div>

<script>
async function loadDashboardData() {
  try {
    const res = await fetch('admin_data.php');
    const data = await res.json();

    document.getElementById('totalUsers').innerText = data.totalUsers;
    document.getElementById('totalMessages').innerText = data.totalMessages;

    renderTable(data.orders, 'ordersContainer', 
      ['created_at','fullname','email','address','payment_method'], 'orders');
  } catch (err) {
    console.error(err);
    document.getElementById('ordersContainer').innerHTML = `<p class="text-danger">Failed to load data.</p>`;
  }
}

function renderTable(data, containerId, fields, tableName) {
  const container = document.getElementById(containerId);
  if (!data || data.length === 0) {
    container.innerHTML = `<p class="text-muted">No data found.</p>`;
    return;
  }

  let html = `<table class="table table-striped table-bordered"><thead><tr>`;
  fields.forEach(f => html += `<th>${f.replace(/_/g,' ').toUpperCase()}</th>`);
  html += `<th>Actions</th></tr></thead><tbody>`;

  data.forEach(row => {
    html += `<tr>`;
    fields.forEach(f => html += `<td>${row[f]}</td>`);
    html += `<td>
      
      <button class="btn btn-sm btn-danger" onclick="deleteItem('${tableName}',${row.id})">Delete</button>
    </td>`;
    html += `</tr>`;
  });

  html += `</tbody></table>`;
  container.innerHTML = html;
}



async function deleteItem(table,id){
  if(!confirm("Are you sure to delete this record?")) return;
  const res = await fetch(`delete.php?table=${table}&id=${id}`);
  const result = await res.text();
  alert(result);
  loadDashboardData();
}

document.getElementById('logoutBtn').addEventListener('click', ()=>{
  window.location.href='login.php';
});

window.onload = loadDashboardData;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
