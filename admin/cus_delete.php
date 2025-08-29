<?php
include 'dbconn.php';

$id = $_GET['id'];

$sql = "DELETE FROM customer WHERE customer_id = $id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Customer deleted successfully'); window.location.href='cus_view.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
