<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0d6efd;
    }
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 15px;
    }
    .alert {
      margin-bottom: 1rem;
    }
    .sidebar { background: #343a40; min-height: 100vh; color: white; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; border-bottom: 1px solid #495057; }
    .sidebar a:hover { background: #495057; }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-4">
          <div class="card shadow-lg">
            <div class="card-body p-5">
              <h2 class="text-center mb-4 text-primary">Admin Login</h2>
              <p class="text-center text-muted mb-4">Access the admin dashboard</p>
              
              <!-- Alert -->
              <div id="alertBox" class="alert alert-danger d-none">
                Invalid credentials! Please try again.
              </div>

              <!-- Login Form -->
              <form id="loginForm" novalidate>
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-control" 
                    placeholder="Enter username" 
                    required
                  >
                  <div class="invalid-feedback">Please enter your username.</div>
                </div>

                <div class="mb-4">
                  <label for="password" class="form-label">Password</label>
                  <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Enter password" 
                    required
                  >
                  <div class="invalid-feedback">Please enter your password.</div>
                </div>

                <div class="d-grid">
                  <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Predefined Admin Credentials
    const ADMIN_USERNAME = "Rudra";
    const ADMIN_PASSWORD = "Rudra@062";

    const loginForm = document.getElementById("loginForm");
    const alertBox = document.getElementById("alertBox");

    // Form Submission
    loginForm.addEventListener("submit", function (e) {
      e.preventDefault();

      // Check HTML5 Validation
      if (!loginForm.checkValidity()) {
        e.stopPropagation();
        loginForm.classList.add("was-validated");
        return;
      }

      // Get form values
      const username = document.getElementById("username").value.trim();
      const password = document.getElementById("password").value.trim();

      // Simple login check
      if (username === ADMIN_USERNAME && password === ADMIN_PASSWORD) {
        alertBox.classList.add("d-none");
        alert("Login successful! Redirecting...");
        window.location.href = "admin.php"; // Change to your dashboard page
      } else {
        alertBox.classList.remove("d-none");
        setTimeout(() => alertBox.classList.add("d-none"), 3000);
      }
    });
  </script>
</body>
</html>
