<?php
session_start();
include 'dbconn.php';
include 'auth_check.php'; // Ensure user is logged in
include 'navbar.php';   


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $delivery = mysqli_query($conn, "SELECT * FROM delivery WHERE order_id='$order_id'");

    if (mysqli_num_rows($delivery) > 0) {
        $row = mysqli_fetch_assoc($delivery);
        echo "Status: {$row['status']} | Date: {$row['delivery_date']}";
    } else {
        echo "No delivery info found.";
    }
}
?>
<h2>Track Order</h2>
<form method="post">
    Order ID: <input type="text" name="order_id" required><br><br>
    <input type="submit" value="Track">
</form>
