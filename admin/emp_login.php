<?php
    session_start();
    include 'dbconn.php'; // your DB connection file
    include 'includes/navbar.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Fetch employee record
        $sql = "SELECT * FROM employee WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            // If passwords are hashed, use password_verify
            if (password_verify($password, $row['password'])) {
                $_SESSION['employee_id'] = $row['employee_id'];
                $_SESSION['employee_name'] = $row['name'];
                header("Location: employee_dashboard.php");
                exit();
            } else {
                echo "<p style='color:red;'>Invalid password.</p>";
            }
        } else {
            echo "<p style='color:red;'>User not found.</p>";
        }
    }
    ?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Login</title>
</head>
<body>
    <h2>Employee Login</h2>
    <form method="post" action="employee_login.php">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>

</body>
</html>


<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>
