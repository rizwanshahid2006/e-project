<?php 
include 'dbconn.php';
include 'auth_check.php';
include 'includes/navbar.php';



// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $order_id = rand(1000000, 9999999); // 7-digit ID
    $customer_id = $_POST['customer_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO orders (order_id, customer_id, product_id, quantity) 
            VALUES ('$order_id', '$customer_id', '$product_id', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Order added successfully'); window.location.href='orders_view.php';</script>";
    } else {
        echo "<script>alert('Error adding order');</script>";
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
<!-- Orders Add Form -->

<div class="container my-5">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Add New Order</h6>

                <form method="POST">
                    <div class="form-group mb-3">
                        <label for="customer_id">Customer ID</label>
                        <input type="text" class="form-control" name="customer_id" required>
                    
  
                          <label for="product_id">Product ID</label>
                          <input type="text" class="form-control" name="product_id" required> 
                
  
                        <label for="quantity">Quantity</label>
                        <input type="number" class="form-control" name="quantity" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Order</button>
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










