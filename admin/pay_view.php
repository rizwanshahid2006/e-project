<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';


$result = mysqli_query($conn, "SELECT * FROM payment");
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

      <!-- Payments List -->
<div class="container my-2">
    <h6 class="mb-4 display-4 fs-4">Payment List</h6> 
    <a href='pay_add.php' class="btn btn-primary mb-3">Add New Payment</a>
    <div class="row g-4">
        <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">
                <table class="table table-bordered">

      <tr>
        <th>ID</th>
        <th>Order ID</th>
        <th>Method</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $row['payment_id'] ?></td>
        <td><?= $row['order_id'] ?></td>
        <td><?= $row['payment_method'] ?></td>
        <td><?= $row['payment_status'] ?></td>
        <td><?= $row['payment_date'] ?></td>
        <td>
          <a href="payment_edit.php?id=<?= $row['payment_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="payment_delete.php?id=<?= $row['payment_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this payment?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
