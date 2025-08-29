<?php
session_start();
include("dbconn.php"); 

$message = "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];

    if($role == "admin"){
        $sql = "SELECT * FROM admin WHERE username='$email'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if($row && $password == $row['password']){
            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = "admin";
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $message = "Invalid Admin credentials!";
        }

    } elseif($role == "employee"){
        $sql = "SELECT * FROM employee WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if($row && $password == $row['password']){
            $_SESSION['employee_id'] = $row['employee_id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = "employee";
            header("Location: employee/dashboard.php");
            exit;
        } else {
            $message = "Invalid Employee credentials!";
        }

    } elseif($role == "customer"){
        $sql = "SELECT * FROM customer WHERE email='$email'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if($row && $password == $row['password']){
            $_SESSION['customer_id'] = $row['customer_id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = "customer";
            header("Location: customer/dashboard.php");
            exit;
        } else {
            $message = "Invalid Customer credentials!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stationery Login</title>
  <style>
    body{
      margin: 0; padding: 0;
      font-family: Arial, sans-serif;
      /* background: linear-gradient(120deg, #007BFF, #00c6ff); */
      height: 100vh;
      display: flex; justify-content: center; align-items: center;
    }
    .login-box{
      background: #fff;
      width: 350px;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      text-align: center;
    }
    .login-box h2{ margin-bottom: 20px; color: #333; }
    .login-box select,
    .login-box input{
      width: 100%; padding: 12px; margin: 8px 0;
      border: 1px solid #ccc; border-radius: 8px;
    }
    .login-box input[type=submit]{
      background: #212529; border: none; color: white;
      font-weight: bold; cursor: pointer; transition: 0.3s;
    }
    .login-box input[type=submit]:hover{ background: #414141ff; color: white; }
    .error{ color: red; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Stationery Login</h2>
    <?php if($message != "") echo "<p class='error'>$message</p>"; ?>
    <form method="post">
      <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="admin">Admin</option>
        <option value="employee">Employee</option>
        <option value="customer">Customer</option>
      </select>
      <input type="text" name="email" placeholder="Enter Email / Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <input type="submit" name="login" value="Login">
    </form>
  </div>
</body>
</html>
