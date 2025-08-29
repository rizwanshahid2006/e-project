<?php
include "dbconn.php";

$id = $_GET['id'];

$sql = "DELETE FROM stock WHERE stock_id=$id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Stock deleted successfully!'); window.location='stock_view.php';</script>";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
