<?php
include 'dbconn.php';
include 'auth_check.php';
include 'includes/navbar.php';
$sql = "SELECT w.*, p.name AS product_name 
        FROM warranty w 
        JOIN product p ON w.product_id = p.product_id";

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



<!-- Warranty List -->
<div class="container my-2">
    <h6 class="mb-4 display-4 fs-4">Warranty List</h6>
    <a href='warr_add.php' class="btn btn-primary mb-3">Add New Warranty</a>


    <div class="row g-2">
        <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">

<?php

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table table-bordered'>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Period</th>
                <th>Terms</th>
                <th>Actions</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['warranty_id']}</td>
                <td>{$row['product_name']}</td>
                <td>{$row['warranty_period']}</td>
                <td>{$row['terms']}</td>
                <td>
                   <a href='warr_edit.php?id={$row['warranty_id']}' class='btn btn-warning'>Edit</a>
                    <a href='warr_delete.php?id={$row['warranty_id']}' class='btn btn-danger'>Delete</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No warranty records found.";
}
?>
            </div>
        </div>
    </div>
</div>

<!-- Product List -->




</div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>
