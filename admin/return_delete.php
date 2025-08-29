<?php
include "dbconn.php";

$id = $_GET['id'];
$sql = "DELETE FROM return_request WHERE request_id=$id";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Request deleted successfully!'); window.location='return_view.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
