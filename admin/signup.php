<?php
session_start();
include 'dbconn.php';
include 'includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert using prepared statement
        $stmt = mysqli_prepare($conn, "INSERT INTO admin (username, password) VALUES (?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Account created successfully.'); 
                window.location.href='dashboard.php';</script>";
                exit;
            } else {
                echo "<script>alert('Signup failed: " . mysqli_error($conn) . "');</script>";
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Database error: Unable to prepare statement.');</script>";
        }
    } else {
        echo "<script>alert('Please fill in all fields.');</script>";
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
                <nav aria-label="breadcrumb">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active" aria-current="page">
                            Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <h4>Signup</h4>
                        <form method="POST">
                            <div class="form-group mb-2">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="form-group mb-2">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <input type="submit" value="Signup" name="signup" class="btn btn-primary w-100">
                            <p class="mt-3 text-center">Already have an account? <a href="admin_login.php">Login here</a></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
</div>
        <!-- content-wrapper ends -->
    
</div>

<?php include 'includes/footer.php'; ?>
