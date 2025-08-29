<?php
include "dbconn.php";
include 'includes/navbar.php';


$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM feedback WHERE feedback_id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sql = "UPDATE feedback SET message='$message' WHERE feedback_id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Feedback updated successfully!'); window.location='feedback_view.php';</script>";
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
      <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
          <i class="mdi mdi-comment"></i>
        </span> Edit Feedback
      </h3>
    </div>

    <div class="row">
      <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <form method="POST">
              <div class="form-group">
                <label>Message</label>
                <textarea name="message" class="form-control" required><?php echo $row['message']; ?></textarea>
              </div>
              <button type="submit" class="btn btn-gradient-primary" name="update">Update Feedback</button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include 'includes/footer.php'; ?>
