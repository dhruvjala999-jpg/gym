<?php
include("connection.php");

// Set JSON response header
header('Content-Type: application/json');

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(["status" => "error", "message" => "Invalid user ID"]);
    exit;
}

$id = intval($_GET['id']);

// Handle form submission (POST request)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);

    $updateSql = "UPDATE registration 
                  SET full_name='$full_name', email='$email', gender='$gender', country='$country' 
                  WHERE id=$id";

    if ($conn->query($updateSql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "User updated successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating user: " . $conn->error]);
    }
    exit;
}

// Fetch user data for editing
$sql = "SELECT * FROM registration WHERE id=$id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$user = $result->fetch_assoc();
?>

<!-- Return form HTML -->
<form id="updateForm" action="update_user.php?id=<?php echo $id; ?>" method="POST">
  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select" required>
      <option value="Male" <?php echo ($user['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
      <option value="Female" <?php echo ($user['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
      <option value="Other" <?php echo ($user['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Country</label>
    <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($user['country']); ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
</form>
