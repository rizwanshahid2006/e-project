<?php
include "dbconn.php";
include "header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="css/contact.css">
</head>
<body>

<header>
     <h2 class="fade-up">CONTACT US</h2>
</header>

<div class="contact-container">

    <!-- Contact Info -->
    <div class="contact-info">
        <h2 class="fade-up">Our Store</h2>
        <p class="fade-up"><strong>Address:</strong> 123 Stationery Street, City, Country</p>
        <p class="fade-up"><strong>Phone:</strong> +92 300 1234567</p>
        <p class="fade-up"><strong>Email:</strong> info@stationerystore.com</p>
        
        <h2 class="fade-up">Find Us Here</h2>
        <p>Easily locate our stationery store and drop by for your favorite essentials.</p>
        <iframe class="fade-up" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.412192284918!2d67.00113621500204!3d24.860734984054514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDUxJzM4LjYiTiA2N8KwMDAnMDcuNiJF!5e0!3m2!1sen!2s!4v1600000000000!5m2!1sen!2s"></iframe>
    </div>

    <!-- Contact Form -->
    <div class="contact-form">
        <h2 class="fade-up">Let’s Connect</h2>
        <div id="error-msg" class="error"></div>
        <form id="contactForm">
            <input class="fade-up" type="text" id="name" placeholder="Your Name" required>
            <input class="fade-up" type="email" id="email" placeholder="Your Email" required>
            <textarea class="fade-up" id="message" rows="5" placeholder="Your Message" required></textarea>
            <button class="fade-up" type="submit">Send Message</button>
        </form>
    </div>
</div>
<script src="js/script.js"></script>



<?php
include "footer.php";
?>
</body>
</html>

