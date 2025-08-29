<?php
include 'includes/navbar.php';
include 'dbconn.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM category WHERE category_id='$id'");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $old_image = $row['image'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $tmp_name = $_FILES['image']['tmp_name'];
        $image_path = "images/categories/" . $image_name;

        if (move_uploaded_file($tmp_name, $image_path)) {
            // delete old image if it exists
            if (!empty($old_image) && file_exists($old_image)) {
                unlink($old_image);
            }
            $final_image = $image_path;  // save full relative path in DB
        } else {
            $final_image = $old_image;
        }
    } else {
        $final_image = $old_image;
    }

    $sql = "UPDATE category 
            SET category_name='" . mysqli_real_escape_string($conn, $name) . "', 
                image='" . mysqli_real_escape_string($conn, $final_image) . "' 
            WHERE category_id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Category updated'); window.location.href='cat_view.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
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

      <!-- Category Update Form -->
      <div class="container my-5">
        <div class="row g-4">
          <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
              <h6 class="mb-4">Update Category</h6>
              <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                  <label>Category Name</label>
                  <input type="text" class="form-control" name="name"
                         value="<?= htmlspecialchars($row['category_name']) ?>" required>
                </div>

                <div class="mb-3">
                  <label>Current Image</label><br>
                  <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                    <img src="<?= $row['image'] ?>" width="100" class="rounded" alt="Category Image">
                  <?php else: ?>
                    <img src="images/placeholder.png" width="100" class="rounded" alt="No Image">
                  <?php endif; ?>
                </div>

                <div class="mb-3">
                  <label>Upload New Image</label>
                  <input type="file" class="form-control" name="image">
                </div>

                <input type="submit" class="btn btn-primary" value="Update Category">
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- End Category Update Form -->

    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
