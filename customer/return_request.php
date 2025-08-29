<?php
session_start();
include  'dbconn.php';
include 'auth_check.php';
include 'navbar.php';
// include 'auth_check.php'; // Ensure user is logged in

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $cid = $_SESSION['customer_id'];

    $query = "INSERT INTO return_request (order_id, customer_id, request_date)
              VALUES ('$order_id', $cid, NOW())";
    if (mysqli_query($conn, $query)) {
        echo "Return/Replacement request submitted.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<h2>Return / Replacement</h2>
<form method="post">
    Order ID: <input type="text" name="order_id" required><br><br>
    <input type="submit" value="Submit Request">
</form>
