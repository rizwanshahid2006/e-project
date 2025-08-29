<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';
// include 'includes/sidebar.php';

if (isset($_POST['add'])) {
    $customer_id = 1; // test ke liye static, baad me session se lega
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $date = date("Y-m-d");

    $sql = "INSERT INTO feedback (customer_id, message, feedback_date) VALUES ('$customer_id','$message','$date')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Feedback added successfully!'); window.location='feedback_view.php';</script>";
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


            <!-- Product Form -->
            
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
          <i class="mdi mdi-comment"></i>
        </span> Add Feedback
      </h3>
    </div>

    <div class="row">
      <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Submit Feedback</h4>
            <form method="POST">
              <div class="form-group">
                <label>Message</label>
                <textarea name="message" class="form-control" required></textarea>
              </div>
              <button type="submit" class="btn btn-gradient-primary" name="add">Add Feedback</button>
            </form>
          </div>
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



