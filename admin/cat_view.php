<?php
include 'dbconn.php';
include 'auth_check.php';
include 'includes/navbar.php';
$result = mysqli_query($conn, "SELECT * FROM category");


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
        <nav aria-label="breadcrumb">
          <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
              <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
            </li>
          </ul>
        </nav>
      </div>

      <!-- Category List -->
      <div class="container my-2">
        <h6 class="mb-4 display-4 fs-4">Category List</h6>
        <a href="cat_add.php" class="btn btn-primary mb-3">Add New Category</a>

        <div class="row g-4">
          <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">

              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>

                  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                      <td><?= $row['category_id']; ?></td>
                      <td><?= $row['category_name']; ?></td>

                      <!-- line 56 below -->
                      <td>
                        <?php if (!empty($row['image'])) { ?>
                          <img src="<?= $row['image'] ?>" width="150">
                        <?php } else { ?>
                          <span class="text-muted">No Image</span>
                        <?php } ?>
                      </td>


                      <td>
                        <a href="cat_edit.php?id=<?= $row['category_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="cat_delete.php?id=<?= $row['category_id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-danger btn-sm">Delete</a>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>
      <!-- End Category List -->

    </div>
    <!-- content-wrapper ends -->
  </div>
</div>

<?php include 'includes/footer.php'; ?>