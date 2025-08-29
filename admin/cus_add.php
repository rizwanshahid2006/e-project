<?php 
session_start();
include 'auth_check.php';
?>

<?php include 'dbconn.php'; 
 include 'includes/navbar.php'; 
// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $name = $_POST['name'];
//     $email = $_POST['email'];
//     $password = $_POST['password'];
//     $address = $_POST['address'];
//     $sql = "INSERT INTO customer (name, email, password ,address) VALUES ('$name', '$email' '$password','$address')";
//     $result = mysqli_query($conn, $sql);

//     if ($result) {
//         echo "<script>alert('Customer added successfully'); window.location.href='cus_view.php';</script>";
//     } else {
//         echo "<script>alert('Error adding customer:);</script>";
//     }
// }

// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }
include 'auth_check.php';
include 'dbconn.php';
include 'includes/navbar.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    // Optional: hash the password before storing
    // $password = password_hash($password, PASSWORD_DEFAULT);

    // Corrected SQL with comma
    $sql = "INSERT INTO customer (name, email, password, address) VALUES ('$name', '$email', '$password', '$address')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Customer added successfully'); window.location.href='cus_view.php';</script>";
    } else {
        echo "<script>alert('Error adding customer: " . mysqli_error($conn) . "');</script>";
    }
}



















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
           
         
        <div class="container my-5">
          <div class="row">
            <div class="col-md-6">
              <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create New Customer</h6>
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
                        placeholder=" Enter passowrd" name="password">
                        
                        <label>Address</label>
                      <input type="text" class="form-control" 
                        placeholder=" Enter address" name="address">
                      
                      </div>
                  
                    <button type="submit" class="btn btn-primary" name="add">Add Customer</button>
                  </form>
                </div>
                </div>
              </div>
              </div>
              </div>
            
            </div>
          
          
          </div>
          <!-- content-wrapper ends -->
          </div>


          <?php include 'includes/footer.php'; ?>