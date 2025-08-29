<?php include 'dbconn.php'; 
include 'auth_check.php';?>
<?php include 'includes/navbar.php'; 
$res = mysqli_query($conn, "SELECT * FROM customer");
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


<!-- customer List -->
<div class="container my-2">
    <h6 class="mb-4 display-4 fs-4">Customer List</h6>
    <a href='cus_add.php' class="btn btn-primary mb-3">Add New Customer</a>


    <div class="row g-4">
        <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>email</th>
                            <th>password</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><?= $row['customer_id']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['password']; ?></td>
                            <td><?= $row['address']; ?></td>
                            <td>
                                <a href="cus_edit.php?id=<?= $row['customer_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="cus_delete.php?id=<?= $row['customer_id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Category List -->




</div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>
