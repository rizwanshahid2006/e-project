<?php 
include 'includes/navbar.php';
include 'dbconn.php';

// Get employee ID from GET
$employee_id = $_GET['id'] ?? null;

if (!$employee_id) {
    echo "<script>alert('No employee ID provided.'); window.location.href='emp_view.php';</script>";
    exit;
}

// Fetch employee data
$stmt = $conn->prepare("SELECT * FROM employee WHERE employee_id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "<script>alert('Employee not found.'); window.location.href='emp_view.php';</script>";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $password   = $_POST['password']; // Ideally hash this: password_hash()
    $created_by = $_POST['created_by'];

    $sql = "UPDATE employee SET name=?, email=?, password=?, created_by=? WHERE employee_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $name, $email, $password, $created_by, $employee_id);

    if ($stmt->execute()) {
        echo "<script>alert('Employee updated successfully'); window.location.href='emp_view.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<div class="container-fluid page-body-wrapper">
  <?php include 'includes/sidebar.php'; ?>

  <div class="main-panel">
    <div class="content-wrapper">
      <div class="page-header">
        <h3 class="page-title">
          <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
          </span> Dashboard
        </h3>
      </div>

      <!-- Employee Update Form -->
      <div class="container my-5">
        <div class="row g-4">
          <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
              <h6 class="mb-4">Update Employee</h6>
              <form method="POST">
                <input type="hidden" name="employee_id" value="<?= $employee_id ?>">

                <div class="mb-3">
                  <label>Name</label>
                  <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                </div>

                <div class="mb-3">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($row['email']) ?>" required>
                </div>

                <div class="mb-3">
                  <label>Password</label>
                  <input type="text" class="form-control" name="password" value="<?= htmlspecialchars($row['password']) ?>" required>
                </div>

                <div class="mb-3">
                  <label>Created By (Admin ID)</label>
                  <input type="number" class="form-control" name="created_by" value="<?= htmlspecialchars($row['created_by']) ?>" required>
                </div>

                <input type="submit" class="btn btn-primary" value="Update Employee">
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- End Update Form -->
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
