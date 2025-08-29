<?php
include "dbconn.php";
$id = $_GET['id'];
$conn->query("DELETE FROM orders WHERE order_id=$id");
header("Location: orders_view.php");
?>
