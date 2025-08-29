<?php
session_start();
include 'dbconn.php';
include 'auth_check.php';
include 'navbar.php';
// require 'auth_check.php'; // Ensure user is logged in
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old = $_POST['old_password'];
    $new = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $cid = $_SESSION['customer_id'];

    $result = mysqli_query($conn, "SELECT password FROM customer WHERE customer_id=$cid");
    $data = mysqli_fetch_assoc($result);

    if (password_verify($old, $data['password'])) {
        mysqli_query($conn, "UPDATE customer SET password='$new' WHERE customer_id=$cid");
        echo "Password changed successfully.";
    } else {
        echo "Old password incorrect.";
    }
}
?>
<h2>Change Password</h2>
<form method="post">
    Old Password: <input type="password" name="old_password" required><br><br>
    New Password: <input type="password" name="new_password" required><br><br>
    <input type="submit" value="Change Password">
</form>
