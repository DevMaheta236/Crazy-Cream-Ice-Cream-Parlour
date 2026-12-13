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

// Update Qty
if (isset($_POST['qty'])) {
    $cart_id = $_POST['cart_id']; 
    $updated_qty = $_POST['qty'];

    if($updated_qty <= 0){
        $warning_msg[] = "Invalid Quantity!";
    }elseif($updated_qty > 10){
        $warning_msg[] = "You can Buy Maximum 10 Ice Creames At a Time.";
    }else{
        $update_cart_qty = "UPDATE cart SET qty = '$updated_qty' WHERE id = $cart_id";
        mysqli_query($conn, $update_cart_qty);
    }
}



// Delete Selected Item
if(isset($_POST['delete_item'])){
    
    $cart_id=$_POST['cart_id'];

    $verify_delete_item="SELECT * FROM cart WHERE id=$cart_id";
    $result_verify=mysqli_query($conn,$verify_delete_item);

    if(mysqli_num_rows($result_verify) > 0){
        $delete_item="DELETE FROM cart WHERE id=$cart_id";
        $result_delete=mysqli_query($conn,$delete_item);
        $success_msg[]="Cart Item Deleted Successfully";
    }else{
        $warning_msg[]="Cart Item Already Deleted";
    }
}

// Empty Cart
if(isset($_POST['empty_cart'])){

    $verify_empty_item="SELECT * FROM cart WHERE user_id=$user_id";
    $result_verify=mysqli_query($conn,$verify_empty_item);

    if(mysqli_num_rows($result_verify) > 0){

        $delete_cart="DELETE FROM cart WHERE user_id=$user_id";
        $result_delete=mysqli_query($conn,$delete_cart);
        $success_msg[]="Cart Has Empty Successfully";
    }else{
        $warning_msg[]="Cart Has Already Empty";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Cart Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

    <?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Cart</h1>
        <p>Your Shopping Cart is where you can review and manage the items you've <br> selected.Easily adjust quantities, remove products or proced to checkout.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Cart
        </span>
    </div>
</div>
    
    <div class="products">
        <div class="heading">
            <h1>My Cart</h1>
            <img src="image/separator-img.png" alt="separator">
        </div>

        <div class="box-container">
            <?php
            $grand_total=0;
            $select_cart="SELECT * FROM cart WHERE user_id=$user_id";
            $result_cart=mysqli_query($conn,$select_cart);

            if(mysqli_num_rows($result_cart) > 0){
                while($fetch_cart=mysqli_fetch_assoc($result_cart)){

                    $product_id=$fetch_cart['product_id'];
                    $select_products="SELECT * FROM products WHERE id=$product_id";
                    $result_products=mysqli_query($conn,$select_products);

                    if(mysqli_num_rows($result_products) > 0){
                        $fetch_products=mysqli_fetch_assoc($result_products);
            ?>
                    <form action="" method="post" class="product_form 
                    <?php  if($fetch_products['stock'] == 0){ echo 'disabled'; } ?>">

                        <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id'] ?>">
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
                            <h3 class="name"><?php echo $fetch_products['name']; ?></h3>

                            <div class="flex-btn">
                                <p class="price"><i class='fa fa-indian-rupee'></i>  <?php echo $fetch_products['price']; ?> /-</p>
                            <input 
                                type="number" 
                                name="qty" 
                                value="<?= $fetch_cart['qty']; ?>" 
                                min="1" 
                                max="10" 
                                maxlength="2"
                                class="qty"
                                data-price="<?= $fetch_products['price']; ?>" 
                                data-subtotal-id="subtotal-<?= $fetch_cart['id'] ?>" 
                                onchange="this.form.submit(); updateSubtotal(this);" >
                            </div>

                            <div class="flex-btn">
                                <p class="sub-total">
                                    Sub Total: 
                                    <span class="sub-total-value" id="subtotal-<?= $fetch_cart['id'] ?>">
                                        <?= $sub_total = $fetch_cart['qty'] * $fetch_products['price']; ?>
                                    </span>
                                </p>
                                <button type="submit" name="delete_item" class="btn" onclick="return confirm('You want to remove item from cart?');">Delete</button>
                            </div>
                        </div>
                    </form>
                    <?php
                $grand_total += $sub_total; 
            }else{
            echo '<div class="empty"><p>No Products Added Yet!</p></div>';
        }
    }
}else{
            echo '<div class="empty"><p>No Products Added Yet!</p></div>';
}
        ?>

        </div>
        <?php 
        if($grand_total != 0){ ?>
        <div class="cart-total">
           <p>Total Amount Payable: <span id="grand-total"><?= $grand_total; ?>/-</span></p>
            <div class="button">
                <form action="" method="post">
                    <button type="submit" name="empty_cart" class="btn" onclick="return confirm('Are you Sure You Want to empty your cart?')">Empty Cart</button>
                </form>
                <a href="checkout.php" class="btn">Proceed To Checkout</a>
            </div>
        </div>
        <?php } ?>
    </div>

<?php include 'pages/footer.php' ?>

<!-- Custom JS Link -->
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>
</body>
</html>