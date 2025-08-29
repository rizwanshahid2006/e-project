<?php
session_start(); // Required to use $_SESSION

include 'dbconn.php';
include 'auth_check.php'; // Ensure the user is logged in
include 'navbar.php';

// Check if employee is logged in
if (!isset($_SESSION['employee_id'])) {
    die("Access denied. Please login first.");
}

$eid = $_SESSION['employee_id'];

// Example: fetch all orders placed by customers (employee side might be viewing all orders, not just their own)
$stmt = $conn->prepare("SELECT * FROM `orders`");
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>All Customer Orders</h2>";
echo "<table border='1'><tr><th>Order ID</th><th>Customer ID</th><th>Product ID</th><th>Quantity</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['order_id']}</td>
        <td>{$row['customer_id']}</td>
        <td>{$row['product_id']}</td>
        <td>{$row['quantity']}</td>
    </tr>";
}

echo "</table>";
?>
