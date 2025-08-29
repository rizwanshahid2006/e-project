<?php
include 'dbconn.php';
if (!isset($_GET['id'])) {
    header("Location: emp_view.php");
    exit;
}
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $employee_id = $_POST['employee_id'];

//     $sql = "DELETE FROM employee WHERE employee_id = ?";

//     $stmt = $conn->prepare($sql);
//     $stmt->bind_param("i", $employee_id);

//     if ($stmt->execute()) {
//         echo "Employee deleted successfully.";
//     } else {
//         echo "Error: " . $stmt->error;
//     }
// }
?>
<?php
 

// $sql = "DELETE FROM employee WHERE employee_id=$id";
// if (mysqli_query($conn, $sql)) {
//     echo "<script>alert('emp deleted'); window.location.href='emp_view.php';</script>";
// } else {
//     echo "<script>alert('Delete failed'); window.location.href='emp_view.php';</script>";
// }

 

        // header("Location: emp_view.php");
        

include 'dbconn.php';

// Check if ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('No employee ID provided.'); window.location.href='emp_view.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Optional: You could first check if the employee exists before deleting
$check = mysqli_query($conn, "SELECT * FROM employee WHERE employee_id = $id");
if (mysqli_num_rows($check) == 0) {
    echo "<script>alert('Employee not found.'); window.location.href='emp_view.php';</script>";
    exit;
}

// Now delete the employee
$sql = "DELETE FROM employee WHERE employee_id = $id";
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Employee deleted successfully.'); window.location.href='emp_view.php';</script>";
} else {
    echo "<script>alert('Error deleting employee: " . mysqli_error($conn) . "'); window.location.href='emp_view.php';</script>";
}
?>





?>