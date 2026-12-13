<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {
$admin_id = '';
header('Location: login.php');
exit();
}

$get_id=$_GET['post_id'];

// Delete Product

if(isset($_POST['delete'])){
    $p_id=$_POST['product_id'];

        $delete_image="SELECT * FROM products WHERE id=$p_id";
        $result_image=mysqli_query($conn,$delete_image);

        $fetch_delete_image=mysqli_fetch_assoc($result_image);

        if($fetch_delete_image['image'] != ''){
            unlink('../uploaded_files' . $fetch_delete_image['image']);
        }

    $delete_product="DELETE FROM products WHERE id=$p_id";
    $delete_result=mysqli_query($conn,$delete_product);
    
    if($delete_result){
        header('Location:view_product.php');
        exit();
    }
    else{
        $warning_msg[]="Error! Product Is Not Deleted";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Read Product Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="read-container">
        <?php include '../pages/header.php'; ?>

        <section class="read_post">
            <div class="product_heading">
                <h1>Product Details</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>
            <div class="read_product_container">
                <?php
                $select_product="SELECT * FROM products WHERE id=$get_id";

                $result_product=mysqli_query($conn,$select_product);
                if(mysqli_num_rows($result_product) > 0){
                    while($fetch_product=mysqli_fetch_assoc($result_product)){
                ?>

                <form action="" method="post">
                    <input type="hidden" name="product_id" value="<?php echo $fetch_product['id'] ?>">
                    <div class="read_status" style="color: 
                            <?php 
                            if($fetch_product['status'] == 'active')
                            {
                                echo 'limegreen'; }else{
                                    echo 'coral';
                                } ?>">
                                <?php echo $fetch_product['status']; ?>
                    </div>

                      <?php 
                        if($fetch_product['image'] != '' ){ ?>
 
                            <img src="../uploaded_files/<?php echo $fetch_product['image'] ?>" alt="" class="image">
                            <?php  } ?>
                    <div class="read_price"><?php echo $fetch_product['price']; ?> /-</div>
                    <div class="read_title"><b style="color: #5c715e;">Product Name:</b><?php echo $fetch_product['name']; ?> </div>
                    <hr>
                    <div class="read_category"><b style="color: #5c715e;">Product Category:</b><?php echo $fetch_product['category_name']; ?> </div>
                    <hr>
                    <div class="read_content"> <b style="color: #5c715e;">Product Description:</b><?php echo $fetch_product['product_details']; ?></div>
                    <hr>
                    <div class="read_product_btn">
                        <a href="edit_product.php?id=<?php echo $fetch_product['id']; ?>" class="edit_btn">Edit </a>
                        <button type="submit" name="delete" class="delete_btn" onclick="return confirm('confirm,delete this product')">Delete</button>
                        <a href="view_product.php?post_id=<?php echo $fetch_product['id']; ?>" class="read_btn">Go Back</a>
                    </div>
                </form>
            <?php
                    }
                }else{
                    ?>
                    <div class="empty">
                    <p>No Products Added Yet! <br> <a href="add_product.php" class="btn" style="margin-top:1.5rem; ">Add Product</a></p>
                    </div>

                <?php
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
