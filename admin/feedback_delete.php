<?php
include "dbconn.php";

$id = $_GET['id'];

$sql = "DELETE FROM feedback WHERE feedback_id=$id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Feedback deleted successfully!'); window.location='feedback_view.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
