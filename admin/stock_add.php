<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';
 
if (isset($_POST['add'])) {
    $product_id = $_POST['product'];
    $quantity   = $_POST['quantity'];

    $sql = "INSERT INTO `stock`(`product_id`, `quantity`) VALUES ('$product_id','$quantity')";
    if (mysqli_query($conn, $sql)) {
        echo "Stock added successfully!";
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


            <!-- Stock Form -->
            <div class="container my-3">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Create New stock</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Product_id</label>
                                        <input type="text" class="form-control" name="product" placeholder="Enter price" required>

                                        <label>Quantitiy</label>
                                        <input type="text" class="form-control" name="quantity" placeholder="Enter description" required>

                                        
                                    </div>

                                    <button type="submit" class="btn btn-primary" name="add">Add stock</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Product Form -->
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>



<!-- <form method="POST">
    Product Name: <input type="text" name="product_name" required><br>
    Category: <input type="text" name="category"><br>
    Quantity: <input type="number" name="quantity" required><br>
    Price: <input type="text" name="price" required><br>
    <button type="submit">Add Stock</button>
</form> -->

