
<?php
include 'includes/navbar.php';
include 'dbconn.php';
// Get customer ID from GET
// $id = $_GET['id'];
// $result = mysqli_query($conn, "SELECT * FROM customer WHERE customer_id = $id");
// $row = mysqli_fetch_assoc($result);

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $name = $_POST['name'];
//     $email = $_POST['email'];
//     $password = $_POST['password']; // Optional: hash
//      $address = $_POST['address'];
//     $update = "UPDATE customer SET name='$name', email='$email', password='$password', address='$address ' WHERE customer_id=$id";
//     if (mysqli_query($conn, $update)) {
//         echo "<script>alert('Customer updated successfully'); window.location.href='cus_view.php';</script>";
//     } else {
//         echo "Error: " . mysqli_error($conn);
//     }
// }


include 'includes/navbar.php';
include 'dbconn.php';

// Get customer ID from GET, validate it as an integer
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid customer ID");
}
$id = intval($_GET['id']);

// Fetch customer data
$result = mysqli_query($conn, "SELECT * FROM customer WHERE customer_id = $id");
if (!$result || mysqli_num_rows($result) == 0) {
    die("Customer not found.");
}
$customer = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    // Optional: hash password (recommended in real projects)
    // $password = password_hash($password, PASSWORD_DEFAULT);

    // Update query
    $update = "UPDATE customer 
               SET name = '$name', email = '$email', password = '$password', address = '$address' 
               WHERE customer_id = $id";

    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Customer updated successfully'); window.location.href='cus_view.php';</script>";
        exit;
    } else {
        echo "Error updating customer: " . mysqli_error($conn);
    }
}
?>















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



<!-- Product Update Form -->

<div class="container my-5">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Update Product</h6>
                <form method="POST">

                    <div class="mb-3">
                        <label>Customer Name</label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($customer['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($customer['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" value="<?= htmlspecialchars($customer['password']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Address</label>
                        <textarea class="form-control" name="address" required><?= htmlspecialchars($customer['address']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" name="update">Update Customer</button>
           </form>


<?php
// if ($_SERVER['REQUEST_METHOD'] == "POST") {
//     $name = $_POST['name'];
//     $email = $_POST['email'];
//     $address = $_POST['address'];
//     $password = $_POST['password'];

//     if (!empty($password)) {
//         $update = "UPDATE customer SET name='$name', email='$email', password='$password', address='$address' WHERE customer_id=$id";
//     } else {
//         $update = "UPDATE customer SET name='$name', email='$email', address='$address' WHERE customer_id=$id";
//     }

//     mysqli_query($conn, $update);
//     header("Location: index.php");
// }
?>






                </div>
        </div>
    </div>
</div>


           </div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>