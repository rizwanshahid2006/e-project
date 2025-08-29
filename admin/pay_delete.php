<?php
include "dbconn.php";
$id = $_GET['id'];
$sql = "DELETE FROM payment WHERE payment_id=$id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Payment deleted successfully!'); window.location='pay_view.php';</script>";
} else {
    echo "Error deleting: " . mysqli_error($conn);
}
?>
