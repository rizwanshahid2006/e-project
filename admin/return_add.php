<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';


if (isset($_POST['add'])) {
    $order_id = $_POST['order_id'];
    $customer_id = $_POST['customer_id'];
    $request_type = $_POST['request_type'];
    $date = date("Y-m-d");

    $sql = "INSERT INTO return_request (order_id, customer_id, request_type, request_date) 
            VALUES ('$order_id', '$customer_id', '$request_type', '$date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Return/Replace request added successfully!'); window.location='return_view.php';</script>";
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

      <!-- Return/Replace Request Form -->
      <div class="container my-3">
        <div class="row">
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add Return/Replace Request</h6>
              </div>
              <div class="card-body">
                <form method="POST">
                  <div class="form-group">
        <label>Order ID</label>
        <input type="text" name="order_id" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Customer ID</label>
        <input type="text" name="customer_id" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Request Type</label>
        <select name="request_type" class="form-control" required>
          <option value="return">Return</option>
          <option value="replace">Replace</option>
        </select>
      </div>
      <button type="submit" name="add" class="btn btn-primary">Submit</button>
    </form>
  </div>
</div>

</div>
</div>





<?php include 'includes/footer.php'; ?>
