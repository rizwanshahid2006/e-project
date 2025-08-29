<?php 
// include 'dbconn.php';

// if (!isset($_GET['id'])) {
//     header("Location: cat_view.php");
//     exit;
// }

// $id = intval($_GET['id']);

// // Fetch the image name from the DB
// $getImageQuery = "SELECT image FROM category WHERE category_id='$id'";
// $imageResult = mysqli_query($conn, $getImageQuery);

// if ($imageResult && mysqli_num_rows($imageResult) > 0) {
//     $imageRow = mysqli_fetch_assoc($imageResult);
//     $imagePath = 'images/beg2.png' . $imageRow['image'];

//     // Delete the category from the DB
//     $delQuery = "DELETE FROM category WHERE category_id='$id'";
//     if (mysqli_query($conn, $delQuery)) {
//         // Remove the image file if it exists and image name is not empty
//         if (!empty($imageRow['image']) && file_exists($imagePath)) {
//             unlink($imagePath);
//         }

//         header("Location: cat_view.php");
//         exit;
//     } else {
//         echo "Error deleting category: " . mysqli_error($conn);
//     }

// } else {
//     echo "<script>alert('Category not found.'); window.location.href='cat_view.php';</script>";
// }
?>
<?php
include 'dbconn.php';

if (!isset($_GET['id'])) {
    header("Location: cat_view.php");
    exit;
}

$id = intval($_GET['id']);

// Step 1: Get all products under this category
$productResult = mysqli_query($conn, "SELECT product_id, image FROM product WHERE category_id = '$id'");
if (mysqli_num_rows($productResult) > 0) {
    while ($product = mysqli_fetch_assoc($productResult)) {
        $productId = $product['product_id'];

        // Step 2: Delete stock records for each product
        mysqli_query($conn, "DELETE FROM stock WHERE product_id = '$productId'");

        // Step 3: Optionally delete warranty and return requests if applicable
        mysqli_query($conn, "DELETE FROM warranty WHERE product_id = '$productId'");
        // mysqli_query($conn, "DELETE FROM return_request WHERE order_id IN (SELECT order_id FROM `order` WHERE product_id = '$productId')");

        // Step 4: Delete order/payment/delivery if needed (optional – depends on policy)

        // Step 5: Delete the product image if it exists
        if (!empty($product['image']) && file_exists("images/" . $product['image'])) {
            unlink("images/" . $product['image']);
        }

        // Step 6: Delete the product itself
        mysqli_query($conn, "DELETE FROM product WHERE product_id = '$productId'");
    }
}

// Step 7: Now get and delete category image
$imageQuery = mysqli_query($conn, "SELECT image FROM category WHERE category_id = '$id'");
if (mysqli_num_rows($imageQuery) > 0) {
    $image = mysqli_fetch_assoc($imageQuery)['image'];
    if (!empty($image) && file_exists("images/" . $image)) {
        unlink("images/" . $image);
    }
}

// Step 8: Finally delete the category
if (mysqli_query($conn, "DELETE FROM category WHERE category_id = '$id'")) {
    echo "<script>alert('Category and its associated products deleted successfully.'); window.location.href='cat_view.php';</script>";
} else {
    echo "Error deleting category: " . mysqli_error($conn);
}
?>
