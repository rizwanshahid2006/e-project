<?php
session_start();
include 'dbconn.php';
include 'auth_check.php';
include 'navbar.php';
 // Ensure user is logged in

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];

    $check = mysqli_query($conn, "SELECT * FROM delivery WHERE order_id='$order_id'");
    if ($check && mysqli_num_rows($check) > 0) {
        $delivery = mysqli_fetch_assoc($check);
        if ($delivery['status'] == 'Dispatched') {
            echo "Cannot cancel. Order already dispatched.";
        } else {
            mysqli_query($conn, "DELETE FROM `order` WHERE order_id='$order_id'");
            echo "Order cancelled.";
        }
    } else {
        mysqli_query($conn, "DELETE FROM `order` WHERE order_id='$order_id'");
        echo "Order cancelled.";
    }
}
?>
<h2>Cancel Order</h2>
<form method="post">
    Order ID: <input type="text" name="order_id" required><br><br>
    <input type="submit" value="Cancel">
</form>
