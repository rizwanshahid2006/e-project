
<?php
include 'dbconn.php';
include 'includes/navbar.php';

$id = $_GET['id'];

$sql = "DELETE FROM warranty WHERE warranty_id = $id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('warranty deleted successfully'); window.location.href='warr_view.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>