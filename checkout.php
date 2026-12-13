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

if(isset($_POST['place_order'])){

    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $address = $_POST['flat'] . ',' . $_POST['street'] . ',' . $_POST['city'] . ',' . $_POST['country'] . ',' . $_POST['pin'];
    $address_type = $_POST['address_type'];
    $method = $_POST['method'];

    if((!preg_match("/^[a-zA-Z ]+$/", $name))){
                $warning_msg[]="Name Can Contains only Letters and Spaces.";
    }elseif(!preg_match("/^[0-9]{10}$/", $number)){
                $warning_msg[]="Mobile Number Must Be have 10 digits.";
    }elseif(!preg_match("/^[0-9]{6}$/", $_POST['pin'])){
                $warning_msg[]="Pincode Must Be have 6 digits.";
    }elseif(!preg_match("/^[a-zA-Z ]+$/", $_POST['city'])){
                $warning_msg[]="City Name Can Contains only Letters and Spaces.";
    }else{

        $verify_cart = "SELECT * FROM cart WHERE user_id=$user_id";
        $result_verify = mysqli_query($conn, $verify_cart);

        if(isset($_GET['get_id'])){
            $get_id = $_GET['get_id'];
            $get_product = "SELECT * FROM products WHERE id=$get_id LIMIT 1";
            $result_product = mysqli_query($conn, $get_product);

            if(mysqli_num_rows($result_product) > 0){
                while($fetch_p = mysqli_fetch_assoc($result_product)){
                    $single_id = unique_id();
                    $product_id = $fetch_p['id'];
                    $price = $fetch_p['price'];
                    $current_stock = $fetch_p['stock'];

                {
                    if($current_stock >= 1){
                        // Insert order
                        $insert_order = "INSERT INTO orders (id,user_id,name,number,email,address,address_type,method,product_id,price,qty) VALUES ($single_id,$user_id,'$name','$number','$email','$address','$address_type','$method',$product_id,'$price','1')";
                        $result_insert = mysqli_query($conn, $insert_order);

                        // Update stock
                        $new_stock = $current_stock - 1;
                        $update_stock = "UPDATE products SET stock=$new_stock WHERE id=$product_id";
                        mysqli_query($conn, $update_stock);

                        echo '<script>
                        alert("Thank You! Your Order is Placed Successfully and We will Complete Your order Within 24 Hours");
                        window.location.href = "orders.php";
                        </script>';
                        exit;
                    } else {
                        $warning_msg[] = "Sorry, this product is out of stock!";
                    }
                }               
            }
        } else {
                $warning_msg[] = "Something went wrong!";
            }
        } elseif(mysqli_num_rows($result_verify) > 0){
            $all_inserted = true;

            while($f_cart = mysqli_fetch_assoc($result_verify)){

                $id = unique_id();
                $pid = $f_cart['product_id'];
                $s_products = "SELECT * FROM products WHERE id=$pid";
                $result_p = mysqli_query($conn, $s_products);
                $f_product = mysqli_fetch_assoc($result_p);

                $product_id = $f_cart['product_id'];
                $price = $f_cart['price'];
                $qty = $f_cart['qty'];
                $current_stock = $f_product['stock'];

                if($current_stock >= $qty){
                        // Insert order
                        $insert_order = "INSERT INTO orders (id,user_id,name,number,email,address,address_type,method,product_id,price,qty) VALUES ($id,$user_id,'$name','$number','$email','$address','$address_type','$method',$product_id,'$price','$qty')";
                        $result_insert = mysqli_query($conn, $insert_order);

                        // Update stock
                        $new_stock = $current_stock - $qty;
                        $update_stock = "UPDATE products SET stock=$new_stock WHERE id=$pid";
                        mysqli_query($conn, $update_stock);
                    } else {
                        $all_inserted = false;
                        $warning_msg[] = "Insufficient stock for product ID: $pid";
                    }
                }

            if($all_inserted){
                // Delete cart
                $delete_cart = "DELETE FROM cart WHERE user_id=$user_id";
                mysqli_query($conn, $delete_cart);
                echo '<script>
                alert("Thank You! Your Order is Placed Successfully and We will Complete Your order Within 30 Minutes.");
                window.location.href = "orders.php";
                </script>';
                exit;
            } else {
                $warning_msg[] = "Some products could not be ordered due to stock issues.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - User Checkout Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Checkout Page</h1>
        <p>Fill the Billing details and enjoy treat of your selected product.if you like it <br> come again to try our different flavours.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Checkout Page
        </span>
    </div>
</div>

<div class="checkouk">
    <div class="heading">
        <h1>Checkout Summary</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <div class="row">
        <form action="" method="post" class="checkout_form">
            <h3>Billing Details</h3>
            <div class="flex">
                <div class="box">
                    <div class="input-field">
                        <p>Your Name:<span>*</span></p>
                        <input type="text" name="name" required maxlength="30" placeholder="Enter Your Name" class="input">
                    </div>
                    <div class="input-field">
                        <p>Your Number:<span>*</span></p>
                        <input type="number" name="number" required maxlength="10" placeholder="Enter Your Number" class="input">
                    </div>
                    <div class="input-field">
                        <p>Your Email:<span>*</span></p>
                        <input type="email" name="email" required  placeholder="Enter Your Email" class="input">
                    </div>
                    <div class="input-field">
                        <p>Payment Method:<span>*</span></p>
                        <select name="method" class="input">
                            <option value="cash on delivery" selected>Cash On Delivery</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <p>Adsdress Type:<span>*</span></p>
                        <select name="address_type" class="input">
                            <option value="Home">Home</option>
                            <option value="Office">Office</option>
                        </select>
                    </div>
                </div>
               <div class="box">
                    <div class="input-field">
                        <p>Address Line 01:<span>*</span></p>
                        <input type="text" name="flat" required maxlength="50" placeholder="eg. flat or building name" class="input">
                    </div>
                    <div class="input-field">
                        <p>Address Line 02:<span>*</span></p>
                        <input type="text" name="street" required maxlength="50" placeholder="eg. street name" class="input">
                    </div>
                    <div class="input-field">
                        <p>City Name:<span>*</span></p>
                        <input type="text" name="city" required  placeholder="Enter Your City" class="input" maxlength="20">
                    </div>
                    <div class="input-field">
                        <p>Choose Country:<span>*</span></p>
                        <select name="country" class="input">
                            <option value="india" selected>India</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <p>Pincode:<span>*</span></p>
                        <input type="number" name="pin" placeholder="eg. 363001" maxlength="6" min="0" class="input">
                    </div>
                </div>
            </div>
            <button type="submit" name="place_order" class="btn">Place Order</button>
        </form>
        <div class="summary">
            <h3>My Bag</h3>
            <div class="box-container">
                <?php
                $grand_total=0;
                if(isset($_GET['get_id'])){
                    $gid=$_GET['get_id'];
                    $select_bag="SELECT * FROM products WHERE id=$gid";
                    $result_bag=mysqli_query($conn,$select_bag);
                    while($fetch_bag=mysqli_fetch_assoc($result_bag)){
                        $sub_total=$fetch_bag['price'];
                        $grand_total += $sub_total;
                ?>
                <div class="flex">
                    <img src="uploaded_files/<?php echo $fetch_bag['image']; ?>" class="image">
                    <div>
                        <h3 class="name"><?php echo $fetch_bag['name']; ?></h3>
                        <p class="price"><i class='fa fa-indian-rupee'></i> <?php echo $fetch_bag['price']; ?> X 1</p> 
                    </div>
                </div>
                <?php
                    }
                }else{
                    $select_cart="SELECT * FROM cart WHERE user_id=$user_id";
                    $result_cart=mysqli_query($conn,$select_cart);

                    if(mysqli_num_rows($result_cart) > 0){
                        while($fetch_cart=mysqli_fetch_assoc($result_cart)){
                            $proid=$fetch_cart['product_id'];
                            $select_products="SELECT * FROM products WHERE id=$proid";
                            $result_products=mysqli_query($conn,$select_products);
                            $fetch_products=mysqli_fetch_assoc($result_products);

                            $qty=$fetch_cart['qty'];
                            $price=$fetch_products['price'];

                            $sub_total = $qty * $price;
                            $grand_total += $sub_total;
                        ?>

                    <div class="flex">
                        <img src="uploaded_files/<?php echo $fetch_products['image']; ?>" class="image">
                        <div>
                            <h3 class="name"><?php echo $fetch_products['name']; ?></h3>
                            <p class="price"><i class='fa fa-indian-rupee'></i>  <?php echo $fetch_products['price']; ?> X <?php echo $fetch_cart['qty']; ?> </p> 
                        </div>
                    </div> 
                    <?php
                        }
                    }else{
                        echo '<p class="empty">Your Cart is empty!</p>';
                    }
                }
                    ?>
            </div>
            <div class="grand-total">
                <div class="summary-row">
                    <span class="label">Delivery:</span>
                    <p class="value green">Free Delivery</p>
                </div>
                <div class="summary-row">
                    <span class="label">Return Policy:</span>
                    <p class="value" style="color: red;">No</p>
                </div>
                <div class="summary-row">
                    <span class="label">Shipping Charges:</span>
                    <p class="value"><i class="fa fa-indian-rupee"></i>  20</p>
                </div>
                <div class="summary-row total">
                    <span class="label">Total Payable Amount:</span>
                    <p class="value"><i class="fa fa-indian-rupee"></i>  <?php echo $grand_total + 20; ?> /-</p>
                </div>
            </div>
        </div>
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