<?php
session_start();
include 'dbconn.php';
include 'includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = mysqli_real_escape_string($conn, $_POST['username']);
  $password = $_POST['password']; // No escaping needed for password

  $sql = "SELECT * FROM admin WHERE username = '$username' LIMIT 1";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) === 1) {
    $admin = mysqli_fetch_assoc($result);

    if (password_verify($password, $admin['password'])) {
      $_SESSION['admin_logged_in'] = true;
      $_SESSION['admin_id'] = $admin['admin_id'];
      $_SESSION['admin_username'] = $admin['username'];
       echo "<script> 
                window.location.href='dashboard.php';
                </script>";
      exit;
    } else {
      echo "<script>alert('Invalid username or password');</script>";
    }
  }
}

?>

<div class="container-fluid page-body-wrapper">


  <?php include 'includes/sidebar.php'; ?>

  <!-- partial -->


  <div class="main-panel">
    <div class="content-wrapper">
      <div class="page-header">
        <h3 class="page-title">
          <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
          </span> Dashboard
        </h3>
        <nav aria-label="breadcrumb">
          <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
              <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
            </li>
          </ul>
        </nav>
      </div>




      <div class="container my-5">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <h4>Login form</h4>
            <form method="POST">
              <div class="form-group mb-2">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="form-group mb-2">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <input type="submit" value="login" name="login" class="btn btn-primary w-100">
              <p class="mt-3 text-center">Already have an account? <a href="signup.php">Register here</a></p>
            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
  <!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>