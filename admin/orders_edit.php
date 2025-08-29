<?php
include "includes/navbar.php";
include "dbconn.php";


if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM orders WHERE order_id = '$order_id'");
    $row = mysqli_fetch_assoc($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $sql = "UPDATE orders SET quantity='$quantity', status='$status' WHERE order_id='$order_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Order Updated Successfully!'); window.location.href='orders_view.php';</script>";
    } else {
        echo "<script>alert('Error Updating Order');</script>";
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

<!-- Orders Update Form -->

<div class="container my-5">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Update Orders</h6>

<form method="POST">
    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
    Quantity: <input type="number" name="quantity" value="<?= $row['quantity'] ?>" required><br>
    Status:
    <select name="status">
        <option value="Placed" <?= $row['status'] == 'Placed' ? 'selected' : '' ?>>Placed</option>
        <option value="Dispatched" <?= $row['status'] == 'Dispatched' ? 'selected' : '' ?>>Dispatched</option>
        <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
        <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
    </select><br>
    <input type="submit" value="Update Order">
</form>


            </div>
        </div>
    </div>
</div>


           </div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>











