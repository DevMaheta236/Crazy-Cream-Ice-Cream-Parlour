<?php
include 'pages/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
}
else{
    $user_id = null;
    header("Location: login.php");
    exit();
}

include 'pages/add_cart.php';

// Delete Selected Item
if(isset($_POST['delete_item'])){
    
    $wishlist_id=$_POST['wishlist_id'];

    $verify_delete_item="SELECT * FROM wishlist WHERE id=$wishlist_id";
    $result_verify=mysqli_query($conn,$verify_delete_item);

    if(mysqli_num_rows($result_verify) > 0){
        $delete_item="DELETE FROM wishlist WHERE id=$wishlist_id";
        $result_delete=mysqli_query($conn,$delete_item);
        $success_msg[]="Item Removed From Wishlist Successfully";
    }else{
        $warning_msg[]="Item Already Removed From Wishlist";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Wishlist Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

    <?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Wishlist</h1>
        <p>Browse and manage all the items you've added to your wishlist, keep <br> trake of your favorite products and make it easier to purchase them letter.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>My Wishlist
        </span>
    </div>
</div>
    
    <div class="products">
        <div class="heading">
            <h1>My Wishlist</h1>
            <img src="image/separator-img.png" alt="separator">
        </div>

        <div class="box-container">
            <?php
            $grand_total=0;
            $select_wishlist="SELECT * FROM wishlist WHERE user_id=$user_id";
            $result_wishlist=mysqli_query($conn,$select_wishlist);

            if(mysqli_num_rows($result_wishlist) > 0){
                while($fetch_wishlist=mysqli_fetch_assoc($result_wishlist)){

                    $product_id=$fetch_wishlist['product_id'];
                    $select_products="SELECT * FROM products WHERE id=$product_id";
                    $result_products=mysqli_query($conn,$select_products);

                    if(mysqli_num_rows($result_products) > 0){
                        $fetch_products=mysqli_fetch_assoc($result_products);
            ?>
                    <form action="" method="post" class="product_form 
                    <?php  if($fetch_products['stock'] == 0){ echo 'disabled'; } ?>">

                        <input type="hidden" name="wishlist_id" value="<?php echo $fetch_wishlist['id'] ?>">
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
                                    <button type="submit" name="add_to_cart">
                                        <i class="fa fa-shopping-cart"></i>
                                    </button>
                                    <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fa fa-eye"></a>
                                    <button type="submit" name="delete_item" onclick="return confirm('You want to remove item from wishlist?');">
                                        <i class="fa fa-x"></i>
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">

                            <div class="flex">
                                <p class="price"><i class='fa fa-indian-rupee'></i>  <?php echo $fetch_products['price']; ?> /-</p>
                            </div>

                            <div class="flex">
                                <input type="hidden" name="qty" required min="1" value="1" max="99" maxlength="2" class="qty">
                                <a href="checkout.php?get_id=<?php echo $fetch_products['id']; ?>">
                                    Buy Now
                                </a>                                
                            </div>
                        </div>
                    </form>
                    <?php
                $grand_total += $fetch_wishlist['price']; 
                        }
                }
            }else{
            echo '<div class="empty"><p>No Products Added Yet!</p></div>';
        }
        ?>
        </div>
    </div>

<?php include 'pages/footer.php' ?>

<!-- Custom JS Link -->
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>
</body>
</html>