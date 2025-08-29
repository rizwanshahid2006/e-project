<?php
include "dbconn.php";
include "header.php";

?>
<?php
$sql = "SELECT * FROM product LIMIT 6"; 
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Karachi Stationers</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #fdfdfc;
      color: #333;
      line-height: 1.7;
      margin: 0;
      padding: 0;
    }
    .about-section {
      max-width: 1100px;
      margin: 0 auto;
      padding: 60px 20px;
    }
    h1, h2 {
      color: #444;
    }
    .fade-text{
      text-align: center;
      margin-bottom: 40px;
      font-size: 36px;
    }
      .fade-text {
  font-size: 40px;
  font-weight: 700;
  color: #333;
  animation: fadeEffect 4s infinite; /* har 4s me repeat hoga */
}

@keyframes fadeEffect {
  0% { opacity: 0; }
  50% { opacity: 1; }
  100% { opacity: 0; }
}

    h2 {
      font-size: 26px;
      margin-top: 30px;
      border-left: 4px solid #d4af37;
      padding-left: 10px;
    }
    p {
      margin-bottom: 15px;
    }
    ul {
      margin: 15px 0 25px 20px;
    }
    ul li {
      margin-bottom: 8px;
    }
    blockquote {
      background: #fff8e7;
      border-left: 5px solid #d4af37;
      padding: 15px 20px;
      margin: 25px 0;
      font-style: italic;
      color: #444;
    }
    .highlight {
      background: #fffdf4;
      border: 1px solid #f1e3c3;
      padding: 15px 20px;
      margin: 20px 0;
      border-radius: 6px;
    }
    /* --- image sections --- */
    .image-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
      margin: 50px 0;
      flex-wrap: wrap;
    }
    .image-section img {
      width: 100%;
      max-width: 480px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .image-section .text {
      flex: 1;
      min-width: 280px;
    }
    footer {
      background: #f8f6f0;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #666;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <div class="about-section">
    <h1 class="fade-text">About Us</h1>

    <p><strong> STATIONERS</strong> is your trusted partner for stationery and office equipment.
    For years, we have been committed to the <em>marketing, sale, and distribution</em> of 
    high-quality stationery products — sourced both locally and imported from around the globe.</p>

    <h2>Our Goal</h2>
    <ul>
      <li>Provide products that deliver the best balance of price and quality.</li>
      <li>Build long-term, reliable relationships with our customers.</li>
    </ul>

    <div class="image-section">
      <div class="text">
        <h2>Why Choose Us?</h2>
        <p>From low minimum order requirements to a wide range of products,  Stationers 
        ensures that every customer finds value under one roof. Quick delivery and sourcing 
        options make us the perfect partner for schools, offices, and businesses.</p>
      </div>
      <img src="images/about1.jpg" alt="Office Supplies">
    </div>

    <h2>Our Strategy</h2>
    <p>We believe that business is an ongoing process, and <strong>customer satisfaction is the key to success</strong>.</p>
    <blockquote>“One satisfied client creates ten new clients.”</blockquote>

    <div class="image-section">
      <img src="images/about2.jpg" alt="stationary">
      <div class="text">
        <h2>Quality & Service</h2>
        <p>We only deal with trusted brands meeting international standards. Our experienced 
        staff and modern inventory system ensure quick sourcing, high fill rates, and 
        excellent customer support. Our goal is simple: <strong>your satisfaction first</strong>.</p>
      </div>
    </div>

    <h2>Our Promise</h2>
    <blockquote>“Providing office and school stationery that meets innovative and high standards in the 
    educational and business sectors.”</blockquote>
  </div>

  <?php
include "footer.php";
?>

</body>
</html>
