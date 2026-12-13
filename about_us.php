<?php
include 'pages/connect.php';

if(isset($_COOKIE['user_id'])){
    $user_id=$_COOKIE['user_id'];
}else{
    $user_id = '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - About Us Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="js/swiper-bundle.min.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

    <?php include 'pages/user_header.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>About Us</h1>
            <p>At Crazy Cream,we craft the finest ice cream using quality <br> ingredients,creating unforgettable flavors that bring joy to every scoop.</p>
            <span>
                <a href="index.php">Home</a>
                <i class="fa fa-arrow-right"></i>About Us
            </span>
        </div>
    </div>

    <!-- Journey Section Starts -->
    <div class="journey">
        <div class="box-container">
            <div class="box">
                <div class="heading">
                    <span>The Ice Cream Dream</span>
                    <h1>Our Journey Began with a simple Dream</h1>
                    <img src="image/separator-img.png" alt="separator">
                </div>
                
                <p>Our goal is to make the best ice cream using only the finest, natural ingredients. From rich, creamy classics to adventurous new creations, every flavor is meticulously crafted in-house to ensure the highest quality and freshness. We take pride in offering a diverse range of options, including dairy-free, vegan, and gluten-free choices, so everyone can find their perfect scoop.</p>  

                <div class="flex-btn">
                    <a href="#" class="btn">Read More</a>
                    <a href="menu.php">Visit Our Shop</a>
                </div>
            </div>
            <div class="box">
                <img src="image/journey-image.jpg" alt="journey">
            </div>
        </div>
    </div>
  
    <!-- Mission Section Starts -->
    <div class="story">
        <div class="heading">
            <h1>Our Mission</h1>
            <img src="image/separator-img.png" alt="separator">
        </div>
        <p>We strive to foster a welcoming <br>
        and joyful environment where customers of <br>
        all ages can gather, celebrate, and make lasting memories. <br> Our commitment extends beyond serving great ice cream.</p>
        <a href="menu.php" class="btn">Visit Our Shop</a>
    </div>
    <!-- Story Section Ends -->
<div class="variety">
    <div class="container">
        <div class="box-container">
            <div class="img-box">
                <img src="image/bg4.jpeg" alt="flavors">
            </div>
            <div class="box">
                <div class="heading">
                    <h1>Variety Flavors</h1>
                    <img src="image/separator-img.png" alt="separator">
                </div>
                <p>At Crazy Cream, we believe every scoop should tell a story. From classic vanilla and rich chocolate to exotic mango and tangy raspberry sorbet, our flavors are crafted to delight every palate. Whether you prefer dairy-free, vegan, or gluten-free options, we have something for everyone.Discover the joy of variety with every bite!</p>
                <a href="menu.php" class="btn">Visit Our Shop</a>
            </div>
        </div>
    </div>
</div>

<!-- Team Section -->
<div class="team">
    <div class="heading">
        <span>Our Team</span>
        <h1>Quality & Passion With Our Services</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <div class="box-container">
        <div class="box">
            <img src="image/team-1.jpg" alt="team1">
            <div class="content">
                <img src="image/shape-19.png" alt="shape">
                <h2>James Carter</h2>
                <p>Team Leader</p>
            </div>
        </div>
        <div class="box">
            <img src="image/team-2.jpg" alt="team2">
            <div class="content">
                <img src="image/shape-19.png" alt="shape">
                <h2>Sophia Williams</h2>
                <p>Ice-Cream Craft Chef</p>
            </div>
        </div>
        <div class="box">
            <img src="image/team-3.jpg" alt="team3">
            <div class="content">
                <img src="image/shape-19.png" alt="shape">
                <h2>Emily Brown</h2>
                <p>Creative Team</p>
            </div>
        </div>
    </div>
</div>

<!-- Testimonial Section -->
<div class="testimonial">
    <div class="heading">
        <h1>Testimonial</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <div class="testimonial-container">
        <div class="slide-row" id="slide">
            <div class="slide-col">
                <div class="user-text">
                    <p>"The Ice Cream Here is a game-changer! The flavors are so unique, and the texture is incredibly smooth. Every visit is an unforgettable experience."</p>
                    <h2>Clara Adams</h2>
                    <p>Food Critic</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial (1).jpg" alt="testimonial">
                </div>
            </div>

            <div class="slide-col">
                <div class="user-text">
                    <p>"I can't get enough of their choco-brownie ice-cream.It's rich,decadent,addictive! The quality keeps me coming back for more."</p>
                    <h2>Jessica Smith</h2>
                    <p>Chef</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial (2).jpg" alt="testimonial">
                </div>
            </div>

            <div class="slide-col">
                <div class="user-text">
                    <p>"Every Scoop brings back cherished memories. Their Red-VelVet ice-cream is a must-try for everyone! It's pure nostalgia in every bite."</p>
                    <h2>Amelia Johnson</h2>
                    <p>Author</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial (3).jpg" alt="testimonial">
                </div>
            </div>

            <div class="slide-col">
                <div class="user-text">
                    <p>"I admire their commitment to quality and natural ingredients. The Strawberry ice-cream cone is my favorite treat! It's refreshing and full of flavor."</p>
                    <h2>Grace Williems</h2>
                    <p>Ice Cream Enthusiast</p>
                </div>
                <div class="user-img">
                    <img src="image/testimonial (4).jpg" alt="testimonial">
                </div>
            </div>
        </div>
    </div>
    <div class="indicator">
        <span class="btn1 active"></span>
        <span class="btn1"></span>
        <span class="btn1"></span>
        <span class="btn1"></span>
    </div>
</div>


<script src="js/swiper-bundle.min.js"></script>
<?php include 'pages/footer.php' ?>

<!-- Custom JS Link -->
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>

</body>
</html>