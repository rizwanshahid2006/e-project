<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';


if (isset($_POST['add'])) {
    $order_id = $_POST['order_id'];
    $method = $_POST['payment_method'];
    $status = $_POST['payment_status'];
    $date = date("Y-m-d");

    $sql = "INSERT INTO payment (order_id, payment_method, payment_status, payment_date) 
            VALUES ('$order_id','$method','$status','$date')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Payment added successfully!'); window.location='payment_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<div class="container-fluid page-body-wrapper">
  <?php include 'includes/sidebar.php'; ?>

  <!-- partial -->

  <div class="main-panel">
    <div class="content-wrapper">
      <div class="page-header">
        <h3 class="page-title">
          <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
          </span> Dashboard
        </h3>
        <nav aria-label="breadcrumb">
          <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
              <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
            </li>
          </ul>
        </nav>
      </div>




<!-- Payment Add Form -->

<div class="container my-3">
        <div class="row">
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add Payment</h6>
              </div>
              <div class="card-body">
    <form method="POST">
      <div class="form-group">
        <label>Order ID</label>
        <input type="text" name="order_id" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Payment Method</label>
        <select name="payment_method" class="form-control" required>
          <option value="Credit Card">Credit Card</option>
          <option value="Cheque">Cheque</option>
          <option value="VPP">VPP</option>
        </select>
      </div>
      <div class="form-group">
        <label>Payment Status</label>
        <select name="payment_status" class="form-control" required>
          <option value="Pending">Pending</option>
          <option value="Cleared">Cleared</option>
          <option value="Failed">Failed</option>
          <option value="Pay on Delivery">Pay on Delivery</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary" name="add">Add Payment</button>
    </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Payment Add Form -->

      </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>


