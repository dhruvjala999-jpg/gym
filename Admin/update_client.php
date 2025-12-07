<?php
include("connection.php");
header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(["status" => "error", "message" => "Invalid ID"]);
    exit;
}
$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);

    $sql = "UPDATE registration SET full_name='$full_name', email='$email', gender='$gender', country='$country' WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Client updated successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
    exit;
}

$res = $conn->query("SELECT * FROM registration WHERE id=$id");
if ($res->num_rows === 0) {
    echo "<p class='text-danger'>Client not found.</p>";
    exit;
}
$client = $res->fetch_assoc();
?>
<form id="updateClientForm" method="POST" action="update_client.php?id=<?php echo $id; ?>">
  <div class="mb-3">
    <label class="form-label">Full Name</label>
    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($client['full_name']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($client['email']); ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select">
      <option value="Male" <?php if ($client['gender']=="Male") echo "selected"; ?>>Male</option>
      <option value="Female" <?php if ($client['gender']=="Female") echo "selected"; ?>>Female</option>
      <option value="Other" <?php if ($client['gender']=="Other") echo "selected"; ?>>Other</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Country</label>
    <input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($client['country']); ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Update Client</button>
</form>
