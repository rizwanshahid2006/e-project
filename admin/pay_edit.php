<?php
include "dbconn.php";
include 'includes/navbar.php';
include 'includes/sidebar.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM payment WHERE payment_id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $order_id = $_POST['order_id'];
    $method = $_POST['payment_method'];
    $status = $_POST['payment_status'];
    $date = $_POST['payment_date'];

    $sql = "UPDATE payment SET 
              order_id='$order_id',
              payment_method='$method',
              payment_status='$status',
              payment_date='$date'
            WHERE payment_id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Payment updated!'); window.location='payment_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="main-panel">
  <div class="content-wrapper">
    <h3>Edit Payment</h3>
    <form method="POST">
      <div class="form-group">
        <label>Order ID</label>
        <input type="text" name="order_id" class="form-control" value="<?= $row['order_id'] ?>" required>
      </div>
      <div class="form-group">
        <label>Payment Method</label>
        <select name="payment_method" class="form-control">
          <option <?= ($row['payment_method']=="Credit Card")?"selected":"" ?>>Credit Card</option>
          <option <?= ($row['payment_method']=="Cheque")?"selected":"" ?>>Cheque</option>
          <option <?= ($row['payment_method']=="VPP")?"selected":"" ?>>VPP</option>
        </select>
      </div>
      <div class="form-group">
        <label>Payment Status</label>
        <select name="payment_status" class="form-control">
          <option <?= ($row['payment_status']=="Pending")?"selected":"" ?>>Pending</option>
          <option <?= ($row['payment_status']=="Cleared")?"selected":"" ?>>Cleared</option>
          <option <?= ($row['payment_status']=="Failed")?"selected":"" ?>>Failed</option>
          <option <?= ($row['payment_status']=="Pay on Delivery")?"selected":"" ?>>Pay on Delivery</option>
        </select>
      </div>
      <div class="form-group">
        <label>Date</label>
        <input type="date" name="payment_date" class="form-control" value="<?= $row['payment_date'] ?>">
      </div>
      <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
