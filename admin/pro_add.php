<?php
include 'dbconn.php';
include 'auth_check.php';

// Fetch categories for dropdown
$cat_result = mysqli_query($conn, "SELECT category_id, category_name FROM category");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 2) . rand(10000, 99999); // e.g. ST12345
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = (int) $_POST['category_id'];

    // Image handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Invalid file type. Only JPG, PNG, GIF allowed.');</script>";
        } elseif ($file_size > $max_size) {
            echo "<script>alert('File size exceeds 2MB limit.');</script>";
        } else {
            // Rename image safely
            $image_name = time() . '_' . basename($_FILES['image']['name']);
            $image_tmp = $_FILES['image']['tmp_name'];

            // Path for DB (relative path)
            $upload_dir = "images/products/";
            $image_path = $upload_dir . $image_name;

            // Ensure folder exists (physical)
            if (!is_dir(__DIR__ . "/" . $upload_dir)) {
                mkdir(__DIR__ . "/" . $upload_dir, 0777, true);
            }

            // Move uploaded file physically
            if (move_uploaded_file($image_tmp, __DIR__ . "/" . $image_path)) {
                // Save PATH in DB instead of only filename
                $sql = "INSERT INTO product (product_id, name, description, price, image, category_id) 
                        VALUES ('$product_id', '$name', '$desc', '$price', '$image_path', '$category_id')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>alert('Product added successfully'); window.location.href='pro_view.php';</script>";
                } else {
                    echo "<script>alert('Database error: " . mysqli_error($conn) . "');</script>";
                }
            } else {
                echo "<script>alert('Image upload failed. Please try again.');</script>";
            }
        }
    } else {
        echo "<script>alert('No image selected or upload error');</script>";
    }
}
?>

<?php include 'includes/navbar.php'; ?>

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

            <!-- Add Product Form -->
            <div class="container my-5">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Add New Product</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="name" required>

                                        <label>Description</label>
                                        <textarea class="form-control" name="description" required></textarea>

                                        <label>Price</label>
                                        <input type="number" step="0.01" class="form-control" name="price" required>

                                        <label>Image</label>
                                        <input type="file" class="form-control" name="image" required>

                                        <label>Category</label>
                                        <select class="form-control" name="category_id" required>
                                            <option value="">-- Select Category --</option>
                                            <?php while ($row = mysqli_fetch_assoc($cat_result)) { ?>
                                                <option value="<?= $row['category_id'] ?>">
                                                    <?= htmlspecialchars($row['category_name']) ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary" name="add">Add Product</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Product Form -->

        </div>
        <!-- content-wrapper ends -->
    </div>

    <?php include 'includes/footer.php'; ?>
</div>
