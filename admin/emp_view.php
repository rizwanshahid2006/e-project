<?php include 'dbconn.php'; 
include 'auth_check.php';
?>
<?php include 'includes/navbar.php'; 
// Fetch employees from DB
// $sql = "SELECT * FROM employee";
$result = mysqli_query($conn, "SELECT * FROM employee");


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

<?php


?>
<!-- Employee List -->
<div class="container my-2">
    <h6 class="mb-4 display-4 fs-4">Employee List</h6>
    <a href='emp_add.php' class="btn btn-primary mb-3">Add New Employee</a>


    <div class="row g-4">
        <div class="col-sm-12 col-md-12">
            <div class="bg-light rounded h-100 p-4">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>created_by</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['employee_id']; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['email']; ?></td>
                             <td><?= $row['password']; ?></td>
                            <td><?= $row['created_by']; ?></td>
                            <td>
                                <a href="emp_edit.php?id=<?= $row['employee_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="emp_delete.php?id=<?= $row['employee_id']; ?>" onclick="return confirm('Are you sure?');" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




    </div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>
