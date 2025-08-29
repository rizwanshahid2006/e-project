<?php
session_start(); //  Start the session to access $_SESSION

include 'dbconn.php';
include 'auth_check.php'; // Ensure user is logged in
include 'navbar.php';

//  Ensure the user is logged in
if (!isset($_SESSION['customer_id'])) {
    die("Access denied. Please log in first.");
}

$cid = $_SESSION['customer_id'];

//  Use prepared statements to prevent SQL injection and handle reserved keywords like `order`
$query = "SELECT w.* FROM warranty w
          JOIN `orders` o ON w.product_id = o.product_id
          WHERE o.customer_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $cid); // 'i' = integer
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Warranty Info</h2>";
echo "<table border='1'><tr>
<th>Product ID</th>
<th>Warranty Period</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['product_id']}</td>
        <td>{$row['warranty_period']}</td>
    </tr>";
}
echo "</table>";
?>
