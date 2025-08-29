<!-- <?php
// session_start(); //  Required for using $_SESSION -->

include 'dbconn.php';
include 'auth_check.php';
include 'navbar.php';
// include 'auth_check.php'; // Ensure user is logged in

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //  Validate input
    if (!isset($_POST['product_id'], $_POST['quantity'])) {
        die("Invalid input data.");
    }

    $product_id = $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];

    if (!isset($_SESSION['customer_id'])) {
        die("Access denied. Please login first.");
    }

    $customer_id = $_SESSION['customer_id'];
    $order_id = str_pad(mt_rand(1, 9999999999999999), 16, '0', STR_PAD_LEFT);

    //  Use prepared statements to avoid SQL injection & syntax errors
    $stmt = $conn->prepare("INSERT INTO `orders` (order_id, customer_id, product_id, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sisi", $order_id, $customer_id, $product_id, $quantity);

    if ($stmt->execute()) {
        echo " Order placed successfully. Order ID: <strong>$order_id</strong>";
    } else {
        echo " Error placing order: " . $stmt->error;
    }

    $stmt->close();
}
?>








<!-- <h2>Place Order</h2>
<form method="post">
    Product ID: <input type="number" name="product_id" required><br><br>
    Quantity: <input type="number" name="quantity" required><br><br>
    <input type="submit" value="Place Order">
</form> -->
 <!-- Product Form -->
            <div class="container my-5">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Create New order</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" >
                                    <div class="form-group">
                              <label> Product ID</label>
                           <input type="number" class="form-control" name="product_id" placeholder="Enter product ID" required>

                                        <label>Quantity</label>
                                        <input type="number" class="form-control" name="quantity" placeholder="Enter quantity" required>
                                     
                        
                                    </div>
    <input type="submit" class="btn btn-primary" value="Place Order">

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Product Form -->
        </div>
    </div>
</div>


