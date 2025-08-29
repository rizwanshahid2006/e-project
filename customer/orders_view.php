<?php
session_start(); //  Required to use $_SESSION

include 'dbconn.php';
include 'auth_check.php';
include 'navbar.php';

// Check if session variable is set
if (!isset($_SESSION['customer_id'])) {
    die("Access denied. Please login first.");
}

$cid = $_SESSION['customer_id'];

//  Use correct table name: Either use `orders` or ensure `order` exists and is backticked
$stmt = $conn->prepare("SELECT * FROM `orders` WHERE customer_id = ?");
$stmt->bind_param("i", $cid);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>My Orders</h2>";
echo "<table border='1'><tr><th>Order ID</th><th>Product ID</th><th>Quantity</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['order_id']}</td>
        <td>{$row['product_id']}</td>
        <td>{$row['quantity']}</td>
    </tr>";
}

echo "</table>";
?>
