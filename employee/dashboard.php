<?php
session_start();
 include 'dbconn.php'; 
 include 'navbar.php';
    include 'auth_check.php'; // Ensure user is logged in
 
 ?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Panel</title>
    <link rel="stylesheet" type="text/css" href="css/assets/style.css">
</head>
<body>
    <h1>Welcome, Employee</h1>
    <ul>
        <li><a href="pro_view.php">View Products</a></li>      
          <li><a href="delivery_status.php"> Delivery Status</a></li>
        <li><a href="orders_view.php">View Orders</a></li>
        <li><a href="change_password.php">Change Password</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
