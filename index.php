<?php
include 'pages/connect.php';

if(isset($_COOKIE['user_id'])){
    $user_id=$_COOKIE['user_id'];
}else{
    $user_id='';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Home Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

    <?php include 'pages/user_header.php'; ?>

    <!-- Home Section Starts -->

    <section class="home" id="home"> 
        <div class="swiper home-slide">
            <div class="swiper-wrapper wrapper">
                <div class="swiper-slide slide">
                    <div class="content">
                        <span>Welcome to the</span>
                        <h3>Classic Crazy<br>Cream Parlour</h3>
                        <p>Crazy in our selection of ice cream,perfectly complemented by fresh berries.</p>
                        <a href="menu.php" class="btn">Shop Now</a>
                    </div>
                    <div class="image">
                        <img src="./image/home-img-1.png" alt="homeImg1">
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="content">
                        <span>Welcome to the</span>
                        <h3>Classic Crazy<br>Cream Parlour</h3>
                        <p>Savor our artisnal ice cream scoops served on fresh,crispy homemade waffle cones.</p>
                        <a href="menu.php" class="btn">Shop Now</a>
                    </div>
                    <div class="image">
                        <img src="./image/home-img-2.png" alt="homeImg2">
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="content">
                        <span>Welcome to the</span>
                        <h3>Classic Crazy<br>Cream Parlour</h3>
                        <p>Experience our Choco-Brownie ice cream paried with chocolate,caramel and fresh raspberries.</p>
                        <a href="menu.php" class="btn">Shop Now</a>
                    </div>
                    <div class="image">
                        <img src="./image/home-img-3.png" alt="homeImg3">
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

       <!-- Service Section -->

    <div class="service">
        <div class="heading">
            <h1 style="text-align: center;">Our Services</h1>
            <img src="image/separator-img.png" alt="separator">
        </div>
        <div class="box-container">
            <!-- Service Item Box1 -->
             <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/services.png" alt="img1">
                    </div>
                </div>
                <div class="detail">
                    <h4>Delivery</h4>
                    <span>Order is delivered within 30 Minutes</span>
                </div>
             </div>
            
             <!-- Service Item Box2 -->
             <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/services (2).png" alt="img5">
                    </div>
                </div>
                <div class="detail">
                    <h4>Support</h4>
                    <span>24*7 Support</span>
                </div>
             </div>

            <!-- Service Item Box3 -->
             <div class="box">
                <div class="icon">
                    <div class="icon-box">
                        <img src="image/service.png" alt="img1">
                    </div>
                </div>
                <div class="detail">
                    <h4>Feedback</h4>
                    <span>We will improve ourself based on Feedback</span>
                </div>
             </div>
        </div>
    </div>
    
    <!-- Categories Section -->
    <div class="categories">
        <div class="heading">
            <h1>Our Categories</h1>
            <img src="image/separator-img.png" alt="separator">
        </div>
        <div class="swiper home-slide">
            <div class="swiper-wrapper wrapper">
                <div class="swiper-slide slide">
                    <div class="box-container">
                        <div class="box">
                                <img src="uploaded_files/chocolate_cone.jpg" alt="category1">
                                <a href="iceCreamCones.php" class="btn">Ice-Cream Cones</a>
                        </div>
                        <div class="box">
                            <img src="uploaded_files/mawaMalai_kulfi.jpg" alt="category2">
                            <a href="iceCreamCandies.php" class="btn">Ice-Cream Candies</a>
                        </div>
                        <div class="box">
                            <img src="uploaded_files/mango_shake.jpg" alt="category3">
                            <a href="milkShakes.php" class="btn">Milkshakes</a>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="box-container">
                        <div class="box">
                                <img src="uploaded_files/chocolate_cup.jpg" alt="category1">
                                <a href="iceCreamCups.php" class="btn">Ice-Cream Cups</a>
                        </div>
                        <div class="box">
                            <img src="uploaded_files/chocolate_scoop.jpg" alt="category2">
                            <a href="iceCreamScoops.php" class="btn">Ice-Cream Scoop</a>
                        </div>
                        <div class="box">
                            <img src="uploaded_files/chocolate_familyPack.jpg" alt="category3">
                            <a href="familyPack.php" class="btn">Family Pack</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

<div class="ice-container">
    <div class="overlay"></div>
    <div class="detail">
        <h1>Ice Cream Turns Every Moment <br> Into Something Special</h1>
        <p>Discover the Magic in every scoop,<br> flavors crafted to brighten your day. 
           Relish in the sweetness of cool treats,<br> made to bring smiles and joy,bite after bite.
        </p>
        <a href="menu.php" class="btn">Shop Now</a>
    </div>
</div>
<!-- Ice-container Section Ends -->

<div class="taste2">
    <div class="t-banner">
        <div class="overlay"></div>
        <div class="detail">
            <h1>Explore Our Best Flavours</h1>
            <p>Let our desserts bring a smile to your face and a spark to your day!</p>
        </div>
    </div>
    <div class="box-container">
        <div class="box">
            <div class="box-overlay"></div>
            <?php
                $select_products="SELECT * FROM products WHERE image='redValvet_cup.jpg'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products) > 0){
                     $fetch_details=mysqli_fetch_assoc($result_products);
                     $id=$fetch_details['id'];
                     $image=$fetch_details['image'];
                     $name=$fetch_details['name'];
            ?>
                <img src="uploaded_files/<?php echo $image; ?>">
                <div class="box-details fadeIn-bottom">
                    <h1><?php echo $name; ?> Cup</h1>
                    <p>This is best flavour in Cups</p>
                    <a href="view_page.php?pid=<?php echo $id; ?>" class="btn">Explore More</a>
                </div>
                <?php } ?>
            </div>
        <div class="box">
            <div class="box-overlay"></div>
            <?php
                $select_products="SELECT * FROM products WHERE image='blueBerry_cone.jpg'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products) > 0){
                     $fetch_details=mysqli_fetch_assoc($result_products);
                     $id=$fetch_details['id'];
                     $image=$fetch_details['image'];
                     $name=$fetch_details['name'];
            ?>
                <img src="uploaded_files/<?php echo $image; ?>">
                <div class="box-details fadeIn-bottom">
                    <h1><?php echo $name; ?> Cone</h1>
                    <p>This is best flavour in Cones</p>
                    <a href="view_page.php?pid=<?php echo $id; ?>" class="btn">Explore More</a>
                </div>
                <?php } ?>
            </div>
        <div class="box">
            <div class="box-overlay"></div>
            <?php
                $select_products="SELECT * FROM products WHERE image='strawberry_scoop.jpg'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products) > 0){
                     $fetch_details=mysqli_fetch_assoc($result_products);
                     $id=$fetch_details['id'];
                     $image=$fetch_details['image'];
                     $name=$fetch_details['name'];
            ?>
                <img src="uploaded_files/<?php echo $image; ?>">
                <div class="box-details fadeIn-bottom">
                    <h1><?php echo $name; ?> Scoop</h1>
                    <p>This is best flavour in Scoops</p>
                    <a href="view_page.php?pid=<?php echo $id; ?>" class="btn">Explore More</a>
                </div>
                <?php } ?>
            </div>
        <div class="box">
            <div class="box-overlay"></div>
            <?php
                $select_products="SELECT * FROM products WHERE image='matla_kulfi.jpg'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products) > 0){
                     $fetch_details=mysqli_fetch_assoc($result_products);
                     $id=$fetch_details['id'];
                     $image=$fetch_details['image'];
                     $name=$fetch_details['name'];
            ?>
                <img src="uploaded_files/<?php echo $image; ?>">
                <div class="box-details fadeIn-bottom">
                    <h1><?php echo $name; ?> Kulfi</h1>
                    <p>This is best flavour in Kulfies</p>
                    <a href="view_page.php?pid=<?php echo $id; ?>" class="btn">Explore More</a>
                </div>
                <?php } ?>
            </div>
        <div class="box">
            <div class="box-overlay"></div>
            <?php
                $select_products="SELECT * FROM products WHERE image='KitKat_shake.jpg'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products) > 0){
                     $fetch_details=mysqli_fetch_assoc($result_products);
                     $id=$fetch_details['id'];
                     $image=$fetch_details['image'];
                     $name=$fetch_details['name'];
            ?>
                <img src="uploaded_files/<?php echo $image; ?>">
                <div class="box-details fadeIn-bottom">
                    <h1><?php echo $name; ?> Shake</h1>
                    <p>This is best flavour in Shakes</p>
                    <a href="view_page.php?pid=<?php echo $id; ?>" class="btn">Explore More</a>
                </div>
                <?php } ?>
            </div>
        <div class="box">
            <div class="box-overlay"></div>
            <?php
                $select_products="SELECT * FROM products WHERE image='chocolate_familyPack.jpg'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products) > 0){
                     $fetch_details=mysqli_fetch_assoc($result_products);
                     $id=$fetch_details['id'];
                     $image=$fetch_details['image'];
                     $name=$fetch_details['name'];
            ?>
                <img src="uploaded_files/<?php echo $image; ?>">
                <div class="box-details fadeIn-bottom">
                    <h1><?php echo $name; ?> FamilyPack</h1>
                    <p>This is best flavour in FamilyPack</p>
                    <a href="view_page.php?pid=<?php echo $id; ?>" class="btn">Explore More</a>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
<!-- Taste2 Section Ends -->

<div class="pride">
    <div class="detail">
        <h1>Experience the Best Of <br> Irresistible Flavors</h1>
        <p>We offer unique ice cream varieties,crafted with care,<br> to bring you the perfect 
        balance of taste and texture every time.</p>
        <a href="menu.php">Shop Now</a>
    </div>
</div>

<!-- Pride Section Ends -->
  


<script src="js/swiper-bundle.min.js"></script>
<?php include 'pages/footer.php' ?>

<!-- Custom JS Link -->
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>

</body>
</html>