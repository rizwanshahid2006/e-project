<?php
session_start();
include 'dbconn.php';
include 'auth_check.php';
include 'navbar.php';

// ✅ Fetch products with category names + image
$sql = "SELECT p.product_id, p.name, p.price, p.image, c.category_name
        FROM product p
        JOIN category c ON p.category_id = c.category_id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching products: " . mysqli_error($conn));
}

echo "<h2>Product Catalog</h2>";
echo "<table border='1' cellpadding='8'>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Availability</th>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $pid = $row['product_id'];

    // ✅ Fetch stock for each product
    $stmt = $conn->prepare("SELECT quantity FROM stock WHERE product_id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $stock_result = $stmt->get_result();
    $stock = $stock_result->fetch_assoc();
    $qty = $stock ? $stock['quantity'] : 0;

    // ✅ Show product info with image
    $imagePath = "images/" . $row['image'];

    echo "<tr>
        <td><img src='$imagePath' alt='{$row['name']}' width='100'></td>
        <td>{$row['name']}</td>
        <td>{$row['category_name']}</td>
        <td>{$row['price']}</td>
        <td>" . ($qty > 0 ? 'In Stock' : 'Out of Stock') . "</td>
    </tr>";
}

echo "</table>";
?>
