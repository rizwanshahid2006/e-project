<?php
session_start();
session_unset();
session_destroy();
header("Location: cus_login.php");
exit();
?>
