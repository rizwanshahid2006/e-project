<?php 
include 'dbconn.php'; 
include 'auth_check.php';
include 'includes/navbar.php'; 

// Fetch products with category in one query
$result = mysqli_query($conn, "
  SELECT p.*, c.category_name 
  FROM product p
  LEFT JOIN category c ON p.category_id = c.category_id
");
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

      <!-- Product List -->
      <div class="container my-2">
        <h6 class="mb-4 display-4 fs-4">Product List</h6>
        <a href="pro_add.php" class="btn btn-primary mb-3">Add New Product</a>

        <div class="row g-4">
          <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                  <tr>
                    <td><?= $row['product_id']; ?></td>
                    <td>
                      <?php if (!empty($row['image']) && file_exists(__DIR__ . '/' . $row['image'])) { ?>
                        <img src="<?= $row['image']; ?>" width="80" height="80" class="rounded" alt="Product Image">
                      <?php } else { ?>
                        <img src="images/placeholder.png" width="80" height="80" class="rounded" alt="No Image">
                      <?php } ?>
                    </td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['price']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><?= $row['category_name'] ?: 'Uncategorized'; ?></td>
                    <td>
                      <a href="pro_edit.php?id=<?= $row['product_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                      <a href="pro_delete.php?id=<?= $row['product_id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- End Product List -->

    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
