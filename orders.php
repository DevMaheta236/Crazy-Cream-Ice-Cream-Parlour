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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Orders Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>My Orders</h1>
        <p>View and manage all of your orders in one place. <br> you can track the status of your orders, view order details and more.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>My Orders
        </span>
    </div>
</div>

<div class="orders">
    <div class="heading">
        <h1>My Orders</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <div class="box-container">
        <?php
            $select_orders="SELECT * FROM orders WHERE user_id=$user_id ORDER BY order_date DESC";
            $result_orders=mysqli_query($conn,$select_orders);
            if(mysqli_num_rows($result_orders) > 0){
                while($fetch_orders=mysqli_fetch_assoc($result_orders)){
                    
                    $product_id=$fetch_orders['product_id'];
                    $select_products="SELECT * FROM products WHERE id=$product_id";
                    $result_products=mysqli_query($conn,$select_products);

                    if(mysqli_num_rows($result_products) > 0){
                        while($fetch_products=mysqli_fetch_assoc($result_products)){
        ?>

        <div class="box" <?php if($fetch_orders['status'] == 'canceled'){ echo 'style="border 2px solid red"';} ?>>
            <a href="view_order.php?get_id=<?php echo $fetch_orders['id']; ?>">
            <img src="uploaded_files/<?php echo $fetch_products['image']; ?>" class="image">
            <p class="date">
                <i class="fa fa-calendar"></i><?php echo $fetch_orders['order_date']; ?>
            </p>
            <div class="content">
                <img src="image/shape-19.png" alt="shape">
                <div class="row">
                    <h3 class="name"><?php echo $fetch_products['name']; ?></h3>
                    <p class="price">Price:<?php echo $fetch_products['price']; ?></p>
                    <p class="status" style="color: 
                    <?php

                        if($fetch_orders['status'] == 'delivered'){
                            echo "green";
                        }elseif($fetch_orders['status'] == 'canceled'){
                            echo "red";
                        }else{
                            echo "orange";
                        }
                    ?>">
                    <?php echo $fetch_orders['status']; ?>
                    </p>
                </div>
            </div>
        </a>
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