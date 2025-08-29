<?php
session_start();
include 'dbconn.php';
include 'auth_check.php';
include 'navbar.php';
// include 'auth_check.php'; // Ensure user is logged in

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $cid = $_SESSION['customer_id'];

    $query = "INSERT INTO feedback (customer_id, message, feedback_date)
              VALUES ($cid, '$msg', NOW())";
    if (mysqli_query($conn, $query)) {
        echo "Feedback submitted.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<h2>Submit Feedback</h2>
<form method="post">
    Message:<br>
    <textarea name="message" required></textarea><br><br>
    <input type="submit" value="Send">
</form>
