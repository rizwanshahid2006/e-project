<?php
include "dbconn.php";
include 'includes/navbar.php';
include 'includes/sidebar.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM return_request WHERE request_id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $order_id = $_POST['order_id'];
    $customer_id = $_POST['customer_id'];
    $request_type = $_POST['request_type'];

    $sql = "UPDATE return_request SET order_id='$order_id', customer_id='$customer_id', request_type='$request_type' 
            WHERE request_id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Request updated successfully!'); window.location='return_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="main-panel">
  <div class="content-wrapper">
    <h3 class="page-title">Edit Request</h3>
    <form method="POST">
      <div class="form-group">
        <label>Order ID</label>
        <input type="text" name="order_id" value="<?= $row['order_id'] ?>" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Customer ID</label>
        <input type="text" name="customer_id" value="<?= $row['customer_id'] ?>" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Request Type</label>
        <select name="request_type" class="form-control" required>
          <option value="return" <?= $row['request_type']=="return" ? "selected" : "" ?>>Return</option>
          <option value="replace" <?= $row['request_type']=="replace" ? "selected" : "" ?>>Replace</option>
        </select>
      </div>
      <button type="submit" name="update" class="btn btn-success">Update</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
