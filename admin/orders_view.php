<?php include 'dbconn.php'; 
include 'auth_check.php';
?>
<?php include 'includes/navbar.php'; ?>
<?php
$customer_id = $_SESSION['customer_id']; // Show only customer's own orders

$sql = "SELECT * FROM orders WHERE customer_id = '$customer_id'";
$result = mysqli_query($conn, $sql);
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


<!-- Orders List -->
<div class="container my-2">
    <h6 class="mb-4 display-4 fs-4">Orders List</h6>
    <a href='orders_add.php' class="btn btn-primary mb-3">Add New Orders</a>


    <div class="row g-4">
        <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                           <th>Order ID</th>
        <th>Product ID</th>
        <th>Quantity</th>
        <th>Order Date</th>
        <th>Delivery Type</th>
        <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            
            <td><?= $row['order_id'] ?></td>
            <td><?= $row['product_id'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['order_date'] ?></td>
            <td><?= $row['delivery_type'] ?></td>
            <td>
                              
                          <a href="orders_edit.php?id=<?= $row['orders_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                           <a href="orders_delete.php?id=<?= $row['orders_id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-danger btn-sm">Delete</a>
                          </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Orders List -->




</div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>
