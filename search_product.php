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
    <title>Crazy Cream - Search Product Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Search Result</h1>
        <p>Search Our Wide range of products. Whether you're looking for new arrivals <br>
            different categories, we have something for everyone. Shop now and enjoy great deals.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Search Result
        </span>
    </div>
</div>

<div class="products">
    <div class="heading">
        <h1>Search Result</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>

    <div class="box-container">
        <?php

            if(isset($_POST['search_product']) || isset($_POST['search_product_btn'])){

                $search_products=$_POST['search_product'];
                $select_products = "SELECT * FROM products WHERE product_keywords LIKE '%$search_products%' AND status='active'";
                $result_products = mysqli_query($conn, $select_products);

                if (mysqli_num_rows($result_products) > 0) {
                    while ($fetch_products = mysqli_fetch_assoc($result_products)) {
        ?>

                    <form action="" method="post" class="product_form 
                    <?php  if($fetch_products['stock'] == 0){ echo 'disabled'; } ?>">
                        <img src="uploaded_files/<?php echo $fetch_products['image']; ?>" class="image">

                        <?php if ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                        <?php } elseif ($fetch_products['stock'] <= 5) { ?>
                            <span class="stock" style="color: red;">Hurry, Only <?php echo $fetch_products['stock']; ?> Left!</span>
                        <?php } else { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                        <?php } ?>

                        <div class="content">
                            <img src="image/shape-19.png" alt="shape">
                            <div class="button">
                                <div>
                                    <h3 class="name"><?php echo $fetch_products['name']; ?></h3>
                                </div>
                                <div>
                                    <button type="submit" name="add_to_cart"><i class="fa fa-shopping-cart"></i></button>
                                    <button type="submit" name="add_to_wishlist"><i class="fa fa-heart"></i></button>
                                    <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>"
                                       class="fa fa-eye"></a>
                                </div>
                            </div>
                            <p class="price"><i class='fa fa-indian-rupee'></i>  <?php echo $fetch_products['price']; ?> /-</p>
                            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                            <div class="menu-btn">
                                <a href="checkout.php?get_id=<?php echo $fetch_products['id']; ?>" class="btn1">Buy Now</a>
                            </div>
                        </div>
                    </form>
                    <?php
                }
            } else {
                echo '<div class="empty"><p>This product is yet not available please Search something else.</p></div>';
            }
        }else{
                echo '<div class="empty"><p>Search Something to get the related Result.</p></div>';
        }
        ?>

    </div>
</div>

<?php include 'pages/footer.php'; ?>
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>
</body>
</html>
