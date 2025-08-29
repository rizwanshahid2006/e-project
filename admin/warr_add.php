<?php
session_start();
include 'auth_check.php'; // Ensure user is logged in
include 'dbconn.php';
include 'includes/navbar.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $warranty_period = $_POST['warranty_period'];
    $terms = $_POST['terms'];

    $sql = "INSERT INTO warranty (product_id, warranty_period, terms) 
            VALUES ('$product_id', '$warranty_period', '$terms')";
    
    if (mysqli_query($conn, $sql)) {
        // Output JS alert and redirect instead of using header()
        echo "<script>
            alert('Warranty added successfully!');
            window.location.href = 'warr_view.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// ✅ Get product list
$product = mysqli_query($conn, "SELECT product_id, name FROM product");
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
      </div>

      <div class="container my-3">
        <div class="row">
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add Warranty</h6>
              </div>
              <div class="card-body">

                <form method="post">  
                  <div class="form-group mb-3">
                    <label>Select Product</label>
                    <select name="product_id" class="form-control" required>
                        <option value="">Select Product</option>
                        <?php while($p = mysqli_fetch_assoc($product)) { ?>
                            <option value="<?= htmlspecialchars($p['product_id']) ?>">
                                <?= htmlspecialchars($p['product_id']) ?> - <?= htmlspecialchars($p['name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                  </div>

                  <div class="form-group mb-3">
                    <label>Warranty Period</label>
                    <input type="text" class="form-control" name="warranty_period" required>
                  </div>

                  <div class="form-group mb-3">
                    <label>Terms</label>
                    <textarea name="terms" class="form-control" required></textarea>
                  </div>

                  <button type="submit" class="btn btn-primary">Add Warranty</button>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

<?php include 'includes/footer.php'; ?>
