<?php 
    $servername = "localhost";
    $username = "root";
    $password = "Anvit*/123";
    $db_name = "furniture_stock";  
    $conn = mysqli_connect($servername, $username, $password, $db_name);
    if(!$conn){
        die("Connection failed".mysqli_connect_error());
    }
    echo "";
    
    ?>
    
    
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>
<body>

<section class="header">

<a href="home.php" class="logo">Rent Furniture</a>
<nav class="navbar">
<a href="home.php">Home</a>
<a href="about.php">About</a>
<a href="book.php">Book Furniture</a>


</nav>




</section>


<section class="home">
    <div class="swiper home-slider">
        <div class="swiper-wrapper">
        <div class="swiper-slide slide" style="background:url(image3.jpg) no-repeat">
                <div class="content">
                       <span>Transform Your Space, Elevate Your Comfort</span>
                       <h3>Crafting Comfort, Defining Style</h3>
                       <a href="book.php" class="btn">Discover more :)</a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background:url(image4.jpg) no-repeat">
                <div class="content">
                       <span>Transform Your Space, Elevate Your Comfort</span>
                       <h3>Crafting Comfort, Defining Style</h3>
                       <a href="book.php" class="btn">Discover more :)</a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background:url(image5.jpg) no-repeat">
                <div class="content">
                       <span>Transform Your Space, Elevate Your Comfort</span>
                       <h3>Crafting Comfort, Defining Style</h3>
                       <a href="book.php" class="btn">Discover more :)</a>
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<section class="services">
    <h1 class="heading-title">OUR SERVICES</h1>
    <div class="box-container">
    <div class="box">
            <img src="icon-1.png" alt="abc">
            <h3>Furniture for home</h3>
        </div>
        <div class="box">
            <img src="icon-4.png" alt="abc">
            <h3>Furniture for flat</h3>
        </div>
        <div class="box">
            <img src="icon-5.png" alt="abc">
            <h3>Furniture for shops</h3>
        </div>
        <div class="box">
            <img src="icon-6.png" alt="abc">
            <h3>Customer Care</h3>
        </div>
        
    </div>
</section>


<section class="home-about">
    <div class="image">
        <img src="image6.jpeg">
    </div>
    <div class="content">
        <h3>About us</h3>
        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempora, distinctio! Sint sit iusto ipsam fugit nulla voluptas aspernatur officiis architecto. Nostrum ut et voluptate eum quis necessitatibus. Autem, nobis reprehenderit esse neque facere vero blanditiis consectetur optio ad illo a atque, tenetur doloribus voluptatibus amet. Dolorum maiores accusantium at officia reiciendis, enim earum commodi aliquam, nostrum soluta consequuntur dolores ab odio assumenda consequatur! Hic corporis qui officiis repellendus ea possimus porro ab tenetur explicabo, eum vitae quam? Officia quam eius explicabo vel maxime? Qui voluptatibus nobis excepturi dolores soluta quasi nam repellendus expedita accusantium consectetur, harum, amet perferendis eius necessitatibus?</p>
        <a href="about.php" class="btn">Read More</a>
    </div>
</section>


<section class="footer">
    <div class="box-container">
        
        <div class="box">
        <h2>Quick Links</h2>
          <a href="home.php">Home</a>
          <a href="about.php">About</a>
          <a href="book.php">Book Furniture</a>
          </div>

          <div class="box">
          <h2>Extra Links</h2>
          <a href="#">Ask Questions</a>
          <a href="#">About us</a>
          <a href="#">Terms and Conditions</a>
          </div>

          <div class="box">
          <h2>Contact Info</h2>
          <a href="#">+91 123-4567-890</a>
          <a href="#">+91 123-4567-890</a>
          <a href="#">abcd@gmail.com</a>
          <a href="#">xyz@hotmail.com</a>
          <a href="#">Sector-62 Noida , INDIA</a>
         
          </div>
          <div class="box">
          <h2>Follow us</h2>
          <a href="www.youtube.com">Youtube</a>
          <a href="#">Instagram</a>
          <a href="#">Youtube</a>
          <a href="#">Twitter</a>
          <a href="#">Reddit</a>
         
          </div>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>

