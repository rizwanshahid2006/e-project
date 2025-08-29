<?php
session_start();                 // ✅ Start the session first
include 'dbconn.php';
include 'auth_check.php';        // ✅ Protects the page
include 'navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Panel</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['customer_name']); ?>!</h2>

    <h3>Customer Dashboard</h3>
    <ul>
        <li><a href="pro_view.php">View Products</a></li>
        <li><a href="place_order.php">Place Order</a></li>
        <li><a href="orders_view.php">View Orders</a></li>
        <li><a href="track_order.php">Track Order</a></li>
        <li><a href="cancel_order.php">Cancel Order</a></li>
        <li><a href="return_request.php">Return / Replacement</a></li>
        <li><a href="warr_view.php">View Warranty</a></li>
        <li><a href="feedback.php">Submit Feedback</a></li>
        <li><a href="change_password.php">Change Password</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
