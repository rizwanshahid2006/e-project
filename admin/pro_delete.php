<?php
include 'dbconn.php';
include 'auth_check.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Delete related stock records first
    $delete_stock = mysqli_query($conn, "DELETE FROM stock WHERE product_id='$id'");
    if (!$delete_stock) {
        echo "<script>alert('❌ Error deleting stock records: " . mysqli_error($conn) . "'); window.location.href='pro_view.php';</script>";
        exit;
    }

    // 2. Delete related order details (if you want cascade here too)
    $delete_orders = mysqli_query($conn, "DELETE FROM orders WHERE product_id='$id'");
    if (!$delete_orders) {
        echo "<script>alert('❌ Error deleting orders: " . mysqli_error($conn) . "'); window.location.href='pro_view.php';</script>";
        exit;
    }

    // 3. Get product image path
    $result = mysqli_query($conn, "SELECT image FROM product WHERE product_id='$id'");
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $image_path = __DIR__ . "/images/products/" . $row['image'];

        // 4. Delete product itself
        $delete = mysqli_query($conn, "DELETE FROM product WHERE product_id='$id'");
        if ($delete) {
            // delete product image if exists
            if (!empty($row['image']) && file_exists($image_path)) {
                unlink($image_path);
            }
            echo "<script>alert('✅ Product deleted successfully'); window.location.href='pro_view.php';</script>";
        } else {
            echo "<script>alert('❌ Error deleting product: " . mysqli_error($conn) . "'); window.location.href='pro_view.php';</script>";
        }
    }
}
?>
