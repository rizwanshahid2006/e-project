<?php
// session_start();

if (!isset($_SESSION['employee_id'])) {
    header("Location: emp_login.php");
    exit();
}

?>







