 <?php  
session_start();
include 'auth_check.php';
include 'dbconn.php'; 
include 'navbar.php';

 ?>


<!DOCTYPE html>
<html>  
<head>
    <title>Delivery Status</title>
    <link rel="stylesheet" type="text/css" href="css/assets/style.css">
</head>
<body>
<div class="container">
    <h2>Update Delivery Status</h2>
    <form method="POST">
        <label>Order ID:</label>
        <input type="text" name="order_id" required>
        <label>Status:</label>
        <input type="text" name="status" required>
        <label>Delivery Date:</label>
        <input type="date" name="delivery_date" required>
        <input type="submit" value="Update">
    </form>

</body>
</html>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $order_id = $_POST['order_id'];
        $status = $_POST['status'];
        $date = $_POST['delivery_date'];
        $employee_email = $_SESSION['employee'];

        // Get employee ID
        $emp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT employee_id FROM employee WHERE email='$employee_email'"));
        $emp_id = $emp['employee_id'];

        $update = "UPDATE delivery SET status='$status', delivery_date='$date', employee_id='$emp_id' WHERE order_id='$order_id'";
        if (mysqli_query($conn, $update)) {
            echo "<p style='color:green;'>Delivery updated successfully.</p>";
        } else {
            echo "<p style='color:red;'>Update failed.</p>";
        }
    }
    ?>
</div>

