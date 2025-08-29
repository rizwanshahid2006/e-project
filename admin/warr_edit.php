<?php 
include 'dbconn.php';
include 'includes/navbar.php';

if (isset($_GET['id'])) {
    $warranty_id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM warranty WHERE warranty_id = '$warranty_id'");
    $row = mysqli_fetch_assoc($result);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $warranty_id = $_POST['warranty_id'];
    $warranty_period = $_POST['warranty_period'];
    $warranty_terms = $_POST['warranty_terms'];

    $sql = "UPDATE warranty SET warranty_period='$warranty_period', terms='$warranty_terms' WHERE warranty_id='$warranty_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Warranty Updated Successfully!'); window.location.href='warr_view.php';</script>";
    } else {
        echo "<script>alert('Error Updating Warranty');</script>";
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












<div class="container my-5">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Update Warranty</h6>

                <?php if (!empty($row)) { ?>
                <form method="post">
                    <div class="form-group mb-3">
                        <label>Warranty ID</label>
                        <input type="text" class="form-control" name="warranty_id" value="<?= htmlspecialchars($row['warranty_id']) ?>" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="warranty_period">Warranty Period</label>
                        <input type="text" class="form-control" name="warranty_period" value="<?= htmlspecialchars($row['warranty_period']) ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Terms</label>
                        <textarea class="form-control" name="warranty_terms" required><?= htmlspecialchars($row['terms']) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Warranty</button>
                </form>
                <?php } else { ?>
                    <div class="alert alert-danger">No warranty found for the given ID.</div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>