<?php
include 'dbconn.php';
include 'auth_check.php';
include 'includes/navbar.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM product WHERE product_id='$id'");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = (int) $_POST['category_id'];
    $old_image = $row['image'];

    // Image update handling
    if (!empty($_FILES['image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Invalid file type. Only JPG, PNG, GIF allowed.');</script>";
        } elseif ($file_size > $max_size) {
            echo "<script>alert('File size exceeds 2MB limit.');</script>";
        } else {
            $image_name = time() . '_' . basename($_FILES['image']['name']);
            $upload_dir = "images/products/";
            $image_path = $upload_dir . $image_name;

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                // Delete old image if exists
                if (!empty($old_image) && file_exists(__DIR__ . '/' . $old_image)) {
                    unlink(__DIR__ . '/' . $old_image);
                }
                $final_image = $image_path; // store full path
            } else {
                $final_image = $old_image;
            }
        }
    } else {
        $final_image = $old_image;
    }

    $sql = "UPDATE product 
            SET name='$name', description='$desc', price='$price', image='$final_image', category_id='$category_id' 
            WHERE product_id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Product updated successfully'); window.location.href='pro_view.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch categories for dropdown
$cat_result = mysqli_query($conn, "SELECT category_id, category_name FROM category");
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

      <!-- Edit Product Form -->
      <div class="container my-5">
        <div class="row">
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Edit Product</h6>
              </div>
              <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                  <div class="form-group">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>

                    <label>Description</label>
                    <textarea class="form-control" name="description" required><?= htmlspecialchars($row['description']) ?></textarea>

                    <label>Price</label>
                    <input type="number" step="0.01" class="form-control" name="price" value="<?= htmlspecialchars($row['price']) ?>" required>

                    <label>Current Image</label><br>
                    <?php if (!empty($row['image']) && file_exists(__DIR__ . '/' . $row['image'])) { ?>
                      <img src="<?= $row['image']; ?>" width="100" height="100" class="rounded mb-2" alt="Product Image">
                    <?php } else { ?>
                      <img src="images/placeholder.png" width="100" height="100" class="rounded mb-2" alt="No Image">
                    <?php } ?>
                    <input type="file" class="form-control" name="image">

                    <label>Category</label>
                    <select class="form-control" name="category_id" required>
                      <option value="">-- Select Category --</option>
                      <?php while ($cat = mysqli_fetch_assoc($cat_result)) { ?>
                        <option value="<?= $cat['category_id'] ?>" <?= ($cat['category_id'] == $row['category_id']) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($cat['category_name']) ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary" name="update">Update Product</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Edit Product Form -->

    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
