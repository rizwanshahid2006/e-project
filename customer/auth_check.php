<?php
// session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: cus_login.php");
    exit();
}




?>
