<?php 
session_start();
include 'auth_check.php';
include 'dbconn.php'; 
include 'includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    // Image Handling
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']); // unique filename
        $tmp_name = $_FILES['image']['tmp_name'];
        $upload_dir = 'images/categories/';
        $image_path = $upload_dir . $image_name;

        // Ensure directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($tmp_name, $image_path)) {
            // Save full relative path in DB
            $sql = "INSERT INTO category (category_name, image) 
                    VALUES ('$name', '$image_path')";
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Category added'); window.location.href='cat_view.php';</script>";
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            echo "<script>alert('Image upload failed');</script>";
        }
    } else {
        echo "<script>alert('No image selected');</script>";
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
            <i class="mdi mdi-home"></i>
          </span> Dashboard
        </h3>
      </div>

      <!-- Category Form -->
      <div class="container my-5">
        <div class="row">
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Create New Category</h6>
              </div>
              <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                  <div class="form-group">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Enter category name" required>

                    <label>Image</label>
                    <input type="file" class="form-control" name="image" required>
                  </div>
                  <button type="submit" class="btn btn-primary" name="add">Add Category</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Category Form -->

    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
