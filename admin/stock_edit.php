<?php
include "dbconn.php";
include 'includes/navbar.php';

$id = $_GET['id']; // stock_id from URL
$result = mysqli_query($conn, "SELECT * FROM stock WHERE stock_id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $product_id = $_POST['product'];
    $quantity   = $_POST['quantity'];

    $sql = "UPDATE stock SET product_id='$product_id', quantity='$quantity' WHERE stock_id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Stock updated successfully!'); window.location='stock_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="container-fluid page-body-wrapper">
  <?php include 'includes/sidebar.php'; ?>
  <div class="main-panel">
    <div class="content-wrapper">
      <div class="page-header">
        <h3 class="page-title">Edit Stock</h3>
      </div>

      <div class="container my-5">
        <div class="row">
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Update Stock</h6>
              </div>
              <div class="card-body">
                <form method="POST">
                  <div class="form-group">
                    <label>Product ID</label>
                    <input type="text" class="form-control" name="product" value="<?php echo $row['product_id']; ?>" required>

                    <label>Quantity</label>
                    <input type="text" class="form-control" name="quantity" value="<?php echo $row['quantity']; ?>" required>
                  </div>
                  <button type="submit" class="btn btn-primary" name="update">Update Stock</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
