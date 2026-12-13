<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream -Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include '../pages/header.php' ?>

        <section class="dashboard">
            <div class="heading">
                <img src="../image/separator-img.png" alt="separator-img">
            </div>

            <div class="box-container">
                <!-- Welcome Box -->
                 <div class="box">
                    <h3>Welcome</h3>
                    <p><?php echo $fetch_profile['name']; ?></p>
                    <a href="update_profile.php" class="btn">Update Profile</a>
                 </div>
                <!-- Message Box -->
                <div class="box">
                    <?php
                    $select_message="SELECT * FROM message";
                    $result_query1=mysqli_query($conn,$select_message);
                    $number_of_messages=mysqli_num_rows($result_query1);
                    ?>

                    <h3><?php echo $number_of_messages ; ?></h3>
                    <p>Total Number of Messages</p>
                    <a href="admin_message.php" class="btn">Unread Messages</a>
                </div>

                    <!-- Add Products Box -->
                    <div class="box">
                    <?php
                    $select_products="SELECT * FROM products";
                    $result_query2=mysqli_query($conn,$select_products);
                    $number_of_products=mysqli_num_rows($result_query2);
                    ?>

                    <h3><?php echo $number_of_products ; ?></h3>
                    <p>Products Added</p>
                    <a href="add_product.php" class="btn">Add Products</a>
                    </div>
                    
                    <!-- Active Products Box -->
                    <div class="box">
                    <?php
                    $select_active_products="SELECT * FROM products WHERE status='active'";
                    $result_query3=mysqli_query($conn,$select_active_products);
                    $number_of_active_products=mysqli_num_rows($result_query3);
                    ?>

                    <h3><?php echo $number_of_active_products; ?></h3>
                    <p>Total Active Products</p>
                    <a href="active_products.php" class="btn">Active Products</a>
                </div>

                    <!-- Deactive Products Box -->
                    <div class="box">
                    <?php
                    $select_deactive_products="SELECT * FROM products WHERE status='deactive'";
                    $result_query4=mysqli_query($conn,$select_deactive_products);
                    $number_of_deactive_products=mysqli_num_rows($result_query4);
                    ?>

                    <h3><?php echo $number_of_deactive_products ; ?></h3>
                    <p>Total Deactive Products</p>
                    <a href="deactive_products.php" class="btn">Deactive Products</a>
                </div>

                    <!-- User Account Box -->
                    <div class="box">
                    <?php
                    $select_users="SELECT * FROM users";
                    $result_query5=mysqli_query($conn,$select_users);
                    $number_of_users=mysqli_num_rows($result_query5);
                    ?>

                    <h3><?php echo $number_of_users ; ?></h3>
                    <p>User Accounts</p>
                    <a href="user_accounts.php" class="btn">See Users</a>
                </div>

                    <!-- Categories Box -->
                    <div class="box">
                    <?php
                    $select_category="SELECT * FROM  category";
                    $result_query6=mysqli_query($conn,$select_category);
                    $number_of_category=mysqli_num_rows($result_query6);
                    ?>

                    <h3><?php echo $number_of_category ; ?></h3>
                    <p>Total Categories</p>
                    <a href="categories.php" class="btn">see categories</a>
                </div>

                    <!-- Orders Box -->
                    <div class="box">
                    <?php
                    $select_orders="SELECT * FROM orders";
                    $result_query7=mysqli_query($conn,$select_orders);
                    $number_of_orders=mysqli_num_rows($result_query7);
                    ?>

                    <h3><?php echo $number_of_orders ; ?></h3>
                    <p>Total Orders Placed</p>
                    <a href="admin_order.php" class="btn">Total Orders</a>
                </div>

                <!-- Confirm Orders Box -->
                <div class="box">
                    <?php
                    $select_confirm_orders="SELECT * FROM orders WHERE status='in progress'";
                    $result_query8=mysqli_query($conn,$select_confirm_orders);
                    $number_of_confirm_orders=mysqli_num_rows($result_query8);
                    ?>

                    <h3><?php echo $number_of_confirm_orders ; ?></h3>
                    <p>Total Confirm Orders</p>
                    <a href="confirm_order.php" class="btn">Confirm Orders</a>
                </div>

                <!-- Canceled Order Box -->
                <div class="box">
                    <?php
                    $select_canceled_orders="SELECT * FROM orders WHERE status='canceled'";
                    $result_query9=mysqli_query($conn,$select_canceled_orders);
                    $number_of_canceled_orders=mysqli_num_rows($result_query9);
                    ?>

                    <h3><?php echo $number_of_canceled_orders ; ?></h3>
                    <p>Total Canceled Orders</p>
                    <a href="cancel_order.php" class="btn">Cancel Orders</a>
                </div>
            </div>
        </section>
    </div>

 <!-- Sweetalert Link -->
<script src="../js/sweetalert.min.js"></script>
<?php include '../pages/alert.php' ?>
<!-- Custom JS Link -->
<script src="../js/admin_script.js"></script>
</body>
</html>
