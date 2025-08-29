<?php
session_start();
include 'dbconn.php';
include 'navbar.php';

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Simple validation
    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check = "SELECT * FROM employee WHERE email='$email'";
        $res = mysqli_query($conn, $check);

        if (mysqli_num_rows($res) > 0) {
            $error = "Email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Admin who created the employee (default = 1 if no session admin logged in)
            $admin_id = isset($_SESSION['admin_id']) ? intval($_SESSION['admin_id']) : 1;

            $insert = "INSERT INTO employee (name, email, password, created_by)
                       VALUES ('$name', '$email', '$hashed_password', $admin_id)";

            if (mysqli_query($conn, $insert)) {
                $success = "✅ Employee registered successfully.";
                echo "<script>
                    alert('Signup successful. You can now login.');
                    window.location.href='emp_login.php';
                  </script>";
            } else {
                $error = "❌ Failed to register employee: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Employee</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <style>
        .container { max-width: 500px; margin: 50px auto; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        input[type="submit"] { margin-top: 15px; background: #007bff; color: #fff; border: none; cursor: pointer; }
        input[type="submit"]:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
    <h2>Register New Employee</h2>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    
    <form method="POST" action="">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <input type="submit" value="Register">
        <p>Already have an account? <a href="emp_login.php">Login</a></p>
    </form>
</div>
</body>
</html>
