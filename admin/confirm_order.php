<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();
}

// Update Order From Database

if(isset($_POST['update_order'])){
    $order_id=$_POST['order_id'];
    $update_payment=$_POST['update_payment'];
    
    if($update_payment == 'Order Delivered'){
        $update_pay="UPDATE orders SET payment_status='paid',status='delivered' WHERE id=$order_id";
        $update_result=mysqli_query($conn,$update_pay);

        $success_msg[]="Order Status Updated Successfully";
    }else{
        $update_pay="UPDATE orders SET payment_status='pending',status='in progress' WHERE id=$order_id";
        $update_result=mysqli_query($conn,$update_pay);

        $success_msg[]="Order Status Updated Successfully";
    }
}

// Delete Order

if(isset($_POST['delete_order'])){
    
    $delete_id=$_POST['order_id'];

    $verify_delete="SELECT * FROM orders WHERE id=$delete_id";
    $result_verify=mysqli_query($conn,$verify_delete);

    if(mysqli_num_rows($result_verify) > 0)
    {
        $delete_order="DELETE FROM orders WHERE id=$delete_id";
        $result_delete=mysqli_query($conn,$delete_order);

        $success_msg[]="Order Deleted Successfully"; 
    }else{
        $warning_msg[]="Order Already Deleted";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Confirm Orders Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">

</head>
<body>
    <div class="main-container6">
        <?php include '../pages/header.php'; ?>

        <section class="order-container">
            
            <div class="order_head">
                <h1>Confirm Orders</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>

            <div class="sub-container">
                <?php
                $select_order="SELECT * FROM orders WHERE status='in progress'";
                $result_order=mysqli_query($conn,$select_order);

                if(mysqli_num_rows($result_order) > 0){
                    while($fetch_order=mysqli_fetch_assoc($result_order)){
                ?>

                <div class="order_box">
                        <div class="order_status" style="color: 
                            <?php 
                            if($fetch_order['status'] == 'in progress')
                            {
                                echo 'orange'; }else{
                                    echo 'red';
                                } ?>">
                                <?php echo $fetch_order['status']; ?>
                        </div>
                        
                        <div class="detail">
                            <p>Order ID: <span><?php echo $fetch_order['id']; ?></span></p>
                            <p>User Name: <span><?php echo $fetch_order['name']; ?></span></p>
                            <p>User Id: <span><?php echo $fetch_order['user_id']; ?></span></p>
                            <p>Placed On: <span><?php echo $fetch_order['order_date']; ?></span></p>
                            <p>User Number: <span><?php echo $fetch_order['number']; ?></span></p>
                            <p>User Email: <span><?php echo $fetch_order['email']; ?></span></p>
                            <?php 
                            $p_id = $fetch_order['product_id'];
                            $select_products="SELECT name,category_name from products WHERE id=$p_id";
                            $result_products=mysqli_query($conn,$select_products);
                            $p_name=mysqli_fetch_assoc($result_products);
                            ?>
                                <p>Ordered Products: 
                                <span><?php echo $p_name['name']; ?></span>   
                                <span><?php echo $p_name['category_name']; ?></span>
                                <span>(<?php echo $fetch_order['qty']; ?>)</span></p>
                            <p>Total Price: <span><?php echo $fetch_order['price'] * $fetch_order['qty'] + 20; ?></span></p>
                            <p>Payment Method: <span><?php echo $fetch_order['method']; ?></span></p>
                            <p>User Address: <span><?php echo $fetch_order['address']; ?></span></p>
                        </div>

                        <form action="" method="post" class="order_details_form">
                            <input type="hidden" name="order_id" value="<?php echo $fetch_order['id']; ?>">
                            <select name="update_payment" class="payment_cat">
                                    <option disabled selected><?php echo $fetch_order['payment_status']; ?></option>
                                    <option value="pending">pending</option>
                                    <option value="Order Delivered">Order Delivered</option>
                            </select>
                            <div class="order_btn">
                                <input type="submit" name="update_order" value="Update Order" class="btn1">
                                <input type="submit" name="delete_order" value="Delete Order" onclick="return confirm('Confirm,Delete This Order')" class="btn2">
                            </div>
                        </form>
                    </div> 
                    <?php
                    } 
                }else{
                    echo '<div class="empty">
                    <p>No Confirm Orders Yet! <br> <a href="dashboard.php" class="btn">
                    Go Back</a></p>
                    </div>';
                }
                ?>  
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