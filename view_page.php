<?php
include 'pages/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
}
else{
    $user_id = null;
}

include 'pages/add_wishlist.php';
include 'pages/add_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Product Details Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Product Details</h1>
        <p>Discover all the information you need about the product you are interested in. <br> Explore features,specification and pricing to help you make informed decision.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Product Details
        </span>
    </div>
</div>

<section class="view_page">
    <div class="heading">
        <h1>Product Details</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>

        <?php

            if(isset($_GET['pid'])){
                
                $pid=$_GET['pid'];
                $select_products = "SELECT * FROM products WHERE id=$pid";
                $result_products = mysqli_query($conn, $select_products);

                if (mysqli_num_rows($result_products) > 0) {
                    while ($fetch_products = mysqli_fetch_assoc($result_products)) {

        ?>

                <form action="" method="post" class="product_form 
                <?php  if($fetch_products['stock'] == 0){ echo 'disabled'; } ?>">
            <div class="img-box">
                <img src="uploaded_files/<?php echo $fetch_products['image']; ?>" class="image">            
            </div>                
            <div class="detail">
                        <?php if ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                        <?php } elseif ($fetch_products['stock'] <= 5) { ?>
                            <span class="stock" style="color: red;">Hurry, Only <?php echo $fetch_products['stock']; ?> Left!</span>
                        <?php } else { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                        <?php } ?>
                <div class="name"><?php echo $fetch_products['name']; ?></div>
                <p class="price"><i class='fa fa-indian-rupee'></i>  <?php echo $fetch_products['price']; ?> /-</p>
                <p class="product-detail"><?php echo $fetch_products['product_details']; ?></p>
                <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                <div class="button">
                    <button type="submit" name="add_to_wishlist" class="btn">Add to Wishlist <i class="fa fa-heart"></i></button>
                    <input type="hidden" name="qty" value="1" min="0" class="quantity">
                    <button type="submit" name="add_to_cart" class="btn">Add to Cart <i class="fa fa-shopping-cart"></i></button>
                </div>
            </div>
        </form>
            <?php
                    }
                }
            }
            ?>
</section>

<div class="products">
    <div class="heading">
        <h1>Smilar Products</h1>
        <img src="image/separator-img.png" alt="separartor">
    </div>
    <?php include 'pages/shop.php' ?>
</div>

<?php include 'pages/footer.php'; ?>
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>
</body>
</html>
