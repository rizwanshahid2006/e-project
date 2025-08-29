<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';
?>
<div class="container-fluid page-body-wrapper">
  <?php include 'includes/sidebar.php'; ?>
    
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

  
      <!-- Stock View Table -->
      
      <div class="row g-3">
        <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">

                  <h6 class="mb-4 display-4 fs-4">Stock List</h6>
                  <a href='stock_add.php' class="btn btn-primary mb-3">Add New Stock</a>

                <table class="table table-bordered">

                    <thead>
            <th>Stock ID</th>
            <th>Product ID</th>
            <th>Quantity</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM stock");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
              <td>".$row['stock_id']."</td>
              <td>".$row['product_id']."</td>
              <td>".$row['quantity']."</td>
              <td>
                <a href='stock_edit.php?id=".$row['stock_id']."' class='btn btn-warning btn-sm'>Edit</a>
                <a href='stock_delete.php?id=".$row['stock_id']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this record?\")'>Delete</a>
              </td>
            </tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
