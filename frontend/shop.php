<?php
include "dbconn.php";
include "header.php";

// Products fetch
$sql = "SELECT * FROM product LIMIT 50";  
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop Page</title>
  <link rel="stylesheet" href="style.css">
  <style>
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    .fade-text {
      font-size: 40px;
      font-weight: 700;
      color: #333;
      animation: fadeEffect 4s infinite;
      text-align: center;
      margin-bottom: 40px;
    }
    @keyframes fadeEffect {
      0% { opacity: 0; }
      50% { opacity: 1; }
      100% { opacity: 0; }
    }
    .filter-buttons {
      text-align: center;
      margin-bottom: 20px;
    }
    .filter-buttons button {
      margin: 5px;
      padding: 10px 20px;
      border: none;
      background: #444;
      color: #fff;
      cursor: pointer;
      border-radius: 5px;
      transition: 0.3s;
    }
    .filter-buttons button:hover {
      background: #fff;
      color: black;
    }
    .product-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .product-card {
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      position: relative;
      transition: 0.3s;
      text-align: center;
      padding-bottom: 40px;
    }
    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .product-card h3 {
      margin: 10px;
      font-size: 18px;
    }
    .add-to-cart {
      position: absolute;
      bottom: -50px;
      left: 0;
      width: 100%;
      background: #fff;
      color: black;
      text-align: center;
      padding: 10px;
      cursor: pointer;
      transition: 0.3s;
    }
    .product-card:hover .add-to-cart {
      bottom: 0;
    }
    .btn {
      color: black;
      text-decoration: none;
      display: block;
      margin: 5px 0;
    }
  </style>
</head>
<body>

  <h1 class="fade-text">Shop Page</h1>

  <!-- Category Buttons -->
  <div class="filter-buttons">
    <button onclick="filterProducts('all')">All</button>
    <button onclick="filterProducts('1')">Art Supplies</button>
    <button onclick="filterProducts('10')">Beauty Products</button>
    <button onclick="filterProducts('11')">Stationery</button>
    <button onclick="filterProducts('4')">Gifts</button>
    <button onclick="filterProducts('5')">Handbags</button>
    <button onclick="filterProducts('12')">Wallets</button>
  </div>

  <!-- Product Cards -->
  <div class="product-container mx-3" id="products">
    <?php
    if(mysqli_num_rows($result) > 0){
      while($row = mysqli_fetch_assoc($result)){
        $id = $row['product_id'];
        $name = $row['name'];
        $price = $row['price'];
        $image = $row['image']; // path saved from admin (e.g. images/categories/xyz.jpg)
        $category = $row['category_id']; 
        ?>
        <div class="product-card cat-<?php echo $category; ?>">
         <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>">
          <h3><?php echo $name; ?></h3>
          <p>Price: Rs. <?php echo $price; ?></p>
          <a href="product_details.php?id=<?php echo $id; ?>" class="btn">View Details</a>
          <div class="add-to-cart">Add to Cart</div>
        </div>
        <?php
      }
    } else {
      echo "<p style='text-align:center;'>No products available</p>";
    }
    ?>
  </div>

  <script>
    function filterProducts(category) {
      let products = document.querySelectorAll('.product-card');
      products.forEach(product => {
        if (category === 'all' || product.classList.contains('cat-' + category)) {
          product.style.display = "block";
        } else {
          product.style.display = "none";
        }
      });
    }
  </script>

<?php
include "footer.php";
?>
</body>
</html>
