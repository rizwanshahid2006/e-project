<?php
include 'dbconn.php';
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);

    // Password hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT * FROM customer WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        echo "<script>alert('Email already registered. Please login.');</script>";
    } else {
        $query = "INSERT INTO customer (name, email, password, address, phone)
                  VALUES ('$name', '$email', '$hashed_password', '$address', '$phone')";
        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Signup successful. You can now login.');
                    window.location.href='cus_login.php';
                  </script>";
            exit;
        } else {
            echo "<script>alert('Database error: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<!-- Signup Form -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2>Customer Signup</h2>
            <form method="post" action="">
                <div class="form-group mb-2">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group mb-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group mb-2">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group mb-2">
                    <label>Address</label>
                    <textarea name="address" class="form-control"></textarea>
                </div>

                <div class="form-group mb-2">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <input type="submit" value="Sign Up" class="btn btn-primary w-100">
                <p class="mt-3 text-center">Already have an account? <a href="cus_login.php">Login</a></p>
            </form>
        </div>
    </div>
</div>
