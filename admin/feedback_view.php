<?php
include "dbconn.php";
include 'auth_check.php';
include 'includes/navbar.php';


$result = mysqli_query($conn, "SELECT * FROM feedback");
?>
<div class="container-fluid page-body-wrapper">
  <?php include 'includes/sidebar.php'; ?>
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
          <i class="mdi mdi-comment"></i>
        </span> view Feedback
      </h3>
    </div>

    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Feedback List</h4>
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Customer</th>
                  <th>Message</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td><?php echo $row['feedback_id']; ?></td>
                  <td><?php echo $row['customer_id']; ?></td>
                  <td><?php echo $row['message']; ?></td>
                  <td><?php echo $row['feedback_date']; ?></td>
                  <td>
                    <a href="feedback_edit.php?id=<?php echo $row['feedback_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="feedback_delete.php?id=<?php echo $row['feedback_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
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
</div>

<?php include 'includes/footer.php'; ?>
