<?php 
session_start();
include 'auth_check.php';
?>

<?php include 'dbconn.php'; ?>
<?php include 'includes/navbar.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];  // You should hash this in production
    $created_by = $_POST['created_by'];

    $sql = "INSERT INTO employee (name, email, password, created_by)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $password, $created_by);

    if ($stmt->execute()) {

        echo "<script>alert('Employee added'); window.location.href='emp_view.php'; </script>";


    } else {
            echo "<script>alert('Employee not added');</script>";

        // echo "Error: " . $stmt->error;
    }
}?>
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
           
                   
        <div class="container my-5">
          <div class="row">
            <div class="col-md-6">
              <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create New Employee</h6>
                </div>
                <div class="card-body">
                  <form method="POST" action="">
                    <div class="form-group">
                      <label> Name</label>
                      <input type="text" class="form-control" 
                        placeholder="Enter name" name="name">

                      <label>Email</label>
                      <input type="text" class="form-control" 
                        placeholder="Enter email" name="email">

                      <label>Password</label>
                      <input type="text" class="form-control" 
                        placeholder="Enter password" name="password">

                      <label>Created_by</label>
                      <input type="number" class="form-control" 
                        placeholder="Enter created_by" name="created_by">
                      
                    </div>
                  
                    <button type="submit" class="btn btn-primary" name="add">Add Employee</button>
                  </form>
</div>
              </div>
              </div>
              </div>
</div>

          </div>
          <!-- content-wrapper ends -->
          </div>


          <?php include 'includes/footer.php'; ?>
          

