cat_view.php

<?php include "../auth.php"; include "../db.php";
if ($_SESSION['user_type'] != 'admin') die("Access denied.");
?>

<h2>Categories</h2>
<a href="add.php">Add New</a> | <a href="../dashboard.php">Back</a><br><br>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Actions</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM category");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['category_id']}</td>
        <td>{$row['category_name']}</td>
        <td>
            <a href='edit.php?id={$row['category_id']}'>Edit</a> |
            <a href='delete.php?id={$row['category_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

cat_add.php

<?php include "../auth.php"; include "../db.php";
if ($_SESSION['user_type'] != 'admin') die("Access denied.");
?>

<h2>Add Category</h2>
<form method="POST">
    <input type="text" name="category_name" placeholder="Category Name" required>
    <button type="submit">Add</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['category_name'];
    mysqli_query($conn, "INSERT INTO category (category_name) VALUES ('$name')");
    header("Location: index.php");
}
?>
cus_delete.php
<?php
include "../auth.php";
include "../db.php";

if ($_SESSION['user_type'] != 'admin') die("Access denied.");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM customer WHERE customer_id = $id");

header("Location: index.php");
?>

cus_edit.php

<?php
include "../auth.php";
include "../db.php";

if ($_SESSION['user_type'] != 'admin') die("Access denied.");

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM customer WHERE customer_id = $id");
$customer = mysqli_fetch_assoc($res);

if (!$customer) {
    echo "Customer not found.";
    exit;
}
?>

<h2>Edit Customer</h2>
<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $customer['name']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $customer['email']; ?>" required><br><br>

    <label>New Password:</label><br>
    <input type="password" name="password" placeholder="Leave blank to keep existing"><br><br>

    <label>Address:</label><br>
    <textarea name="address"><?php echo $customer['address']; ?></textarea><br><br>

    <button type="submit">Update</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $update = "UPDATE customer SET name='$name', email='$email', password='$password', address='$address' WHERE customer_id=$id";
    } else {
        $update = "UPDATE customer SET name='$name', email='$email', address='$address' WHERE customer_id=$id";
    }

    mysqli_query($conn, $update);
    header("Location: index.php");
}
?>

cus_view.php


<?php include "../auth.php"; include "../db.php";
if ($_SESSION['user_type'] != 'admin') die("Access denied.");
?>

<h2>Customers</h2>
<a href="add.php">Add New</a> | <a href="../dashboard.php">Back</a><br><br>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM customer");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['customer_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='edit.php?id={$row['customer_id']}'>Edit</a> |
            <a href='delete.php?id={$row['customer_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

cus_delete.php

<?php
include "../auth.php";
include "../db.php";

if ($_SESSION['user_type'] != 'admin') die("Access denied.");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM customer WHERE customer_id = $id");

header("Location: index.php");
?>

cus_edit.php

<?php
include "../auth.php";
include "../db.php";

if ($_SESSION['user_type'] != 'admin') die("Access denied.");

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM customer WHERE customer_id = $id");
$customer = mysqli_fetch_assoc($res);

if (!$customer) {
    echo "Customer not found.";
    exit;
}
?>

<h2>Edit Customer</h2>
<form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $customer['name']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $customer['email']; ?>" required><br><br>

    <label>New Password:</label><br>
    <input type="password" name="password" placeholder="Leave blank to keep existing"><br><br>

    <label>Address:</label><br>
    <textarea name="address"><?php echo $customer['address']; ?></textarea><br><br>

    <button type="submit">Update</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $update = "UPDATE customer SET name='$name', email='$email', password='$password', address='$address' WHERE customer_id=$id";
    } else {
        $update = "UPDATE customer SET name='$name', email='$email', address='$address' WHERE customer_id=$id";
    }

    mysqli_query($conn, $update);
    header("Location: index.php");
}
?>

cus_add.php

<?php include "../auth.php"; include "../db.php";
if ($_SESSION['user_type'] != 'admin') die("Access denied.");
?>

<h2>Add Customer</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <textarea name="address" placeholder="Address"></textarea><br>
    <button type="submit">






