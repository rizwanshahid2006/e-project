<?php 
session_start();
include 'dbconn.php'; 
include 'auth_check.php'; // Ensure user is logged in 
include 'navbar.php';
?>
 
<h2>Product Catalog</h2>
<table border="1">
    <tr>
        <th>Product ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Description</th>
        <th>Price</th>
        <th>Image</th>
    </tr>
    <?php
    $query = "SELECT * FROM product";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td><img src='images/{$row['image']}' width='100'></td>
                <td>{$row['product_id']}</td>
                <td>{$row['name']}</td>
                <td>" . (isset($row['category']) ? $row['category'] : 'N/A') . "</td>
                <td>{$row['description']}</td>
                <td>{$row['price']}</td>
              </tr>";
    }
    ?>
</table>


