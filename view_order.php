<?php
include 'pages/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
}
else{
    $user_id = null;
}

if(isset($_GET['get_id'])){
    $get_id=$_GET['get_id'];
}else{
    $get_id=null;
    header("Location: orders.php");
}

if (isset($_POST['cancel'])) {
    // Get the order details
    $order_query = "SELECT product_id, qty FROM orders WHERE id = $get_id";
    $order_result = mysqli_query($conn, $order_query);

    if (mysqli_num_rows($order_result) > 0) {
        $order_data = mysqli_fetch_assoc($order_result);
        $product_id = $order_data['product_id'];
        $qty = $order_data['qty'];

        // Increase the stock
        $update_stock = "UPDATE products SET stock = stock + $qty WHERE id = $product_id";
        mysqli_query($conn, $update_stock);

        // Cancel the order
        $update_order = "UPDATE orders SET status = 'canceled' WHERE id = $get_id";
        mysqli_query($conn, $update_order);
    }

    header("Location: orders.php");
    exit();
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - View Order Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Order Details</h1>
        <p>Review all the information about your order, including items <br> purchased, keep track of your order and manage your purchases with ease.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Order Details
        </span>
    </div>
</div>

<div class="order-detail">
    <div class="heading">
        <h1>Order Details</h1>
        <p>Get a detailed summary of your order and manage your order efficiently with ease.</p>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <div class="box-container">
        <?php
            $grand_total=0;
            $select_order="SELECT * FROM orders WHERE id=$get_id LIMIT 1";
            $result_order=mysqli_query($conn,$select_order);
            if(mysqli_num_rows($result_order) > 0){

                while($fetch_order=mysqli_fetch_assoc($result_order)){

                    $product_id=$fetch_order['product_id'];
                    $select_product="SELECT * FROM products WHERE id=$product_id LIMIT 1";
                    $result_product=mysqli_query($conn,$select_product);
                    if(mysqli_num_rows($result_product) > 0){

                    while($fetch_product=mysqli_fetch_assoc($result_product)){

                    $sub_total=$fetch_order['price'] * $fetch_order['qty'];
                    $grand_total += $sub_total;

        ?>
        <div class="box">
            <div class="col">
                <p class="title">
                    <i class="fa fa-calendar"></i><?php echo $fetch_order['order_date']; ?> 
                </p>
                <img src="uploaded_files/<?php echo $fetch_product['image']; ?>" class="image">
                <p class="price"><i class="fa fa-indian-rupee"></i>  <?php echo $fetch_order['price']; ?> /-</p>
                <h3 class="name"><?php echo $fetch_product['name']; ?></h3>
        </div>
            <div class="col">
                <p class="title">Billing Address</p>
                <p class="user">
                    <i class="fa fa-user"></i><?php echo $fetch_order['name']; ?>
                </p>
                <p class="user">
                    <i class="fa fa-phone"></i><?php echo $fetch_order['number']; ?>
                </p>
                <p class="user">
                    <i class="fa fa-envelope"></i><?php echo $fetch_order['email']; ?>
                </p>
                <p class="user">
                    <i class="fa fa-location-dot"></i><?php echo $fetch_order['address']; ?>
                </p>
                <p class="status" style="color:
                <?php  
                    if($fetch_order['status'] == 'delivered'){
                        echo "green";
                    }elseif($fetch_order['status'] == 'canceled'){
                        echo "red";
                    }else{
                        echo "orange";
                    }
                ?>"><?php echo $fetch_order['status']; ?></p>

                <?php
                    if($fetch_order['status'] == 'canceled'){?>
                    
                    <h3 style="color: var(--main-color);">Website: Canceled This Order</h3>
                
                    <?php
                    }elseif($fetch_order['status'] == 'delivered'){
                    ?>  
                    
                    <h3 style="color: var(--main-color)">Order is Deliverd Successfully On <br><br>
                    <i class="fa fa-calendar"></i>  <?php echo $fetch_order['delivery_date']; ?>
                    </h3>
 
                    <?php
                    }else{
                        ?>
                        <form action="" method="post">
                            <input type="hidden" name="reorder_product_id" value="<?php echo $fetch_product['id']; ?>">
                            <input type="hidden" name="reorder_qty" value="<?php echo $fetch_order['qty']; ?>">
                            <button type="submit" name="cancel" class="btn" style="line-height: 3;" onclick="return confirm('Confirm Cancel this order?');">Cancel Order</button>
                        </form>

                    <?php
                    }
                    ?>
            </div>
        <div class="col">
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
                    <span class="label">Price:</span>
                    <p class="value"><i class="fa fa-indian-rupee"></i>  <?php echo $fetch_order['price']; ?></p>
                </div>
               <div class="summary-row">
                    <span class="label">Total Quantity:</span>
                    <p class="value"><?php echo $fetch_order['qty']; ?></p>
                </div>
                <div class="summary-row">
                    <span class="label">Shipping Charges:</span>
                    <p class="value"><i class="fa fa-indian-rupee"></i> 20</p>
                </div>
                <div class="summary-row total">
                    <span class="label">Total Payable Amount:</span>
                    <p class="value"><i class="fa fa-indian-rupee"></i>  <?php echo $grand_total + 20; ?> /-</p>
                </div>
            </div>          
        </div>
        </div>

        <?php
                }
            }
        }
    }else{
                echo "<p class='empty'>No orders have been placed yet!</p>";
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