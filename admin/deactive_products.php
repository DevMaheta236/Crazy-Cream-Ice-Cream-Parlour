<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}

// Delete Product

if(isset($_POST['delete'])){
    $p_id=$_POST['product_id'];

    $delete_product="DELETE FROM products WHERE id=$p_id";
    $delete_result=mysqli_query($conn,$delete_product);

    if($delete_result){
        $success_msg[]="Product Deleted Successfully";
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
    <title>Crazy Cream - View-Deactive Product Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
   <div class="main-container2">
    <?php include '../pages/header.php'; ?>
    <div class="show-post">
        <div class="p_heading">
            <h1>Deactive Products</h1>
            <img src="../image/separator-img.png" alt="separator image">
        </div>

<!-- Filter Section -->
    <div class="category_container">
        <form action="" method="post" class="category_form">
            <div class="field full-width">
                <label>--Select Category--</label>
                <select name="select_cat" onchange="this.form.submit()">
                    <option disabled selected>Choose Category</option>
                    <?php
                    $select_category = "SELECT * FROM category";
                    $result_category = mysqli_query($conn, $select_category);
                    if (mysqli_num_rows($result_category) > 0) {
                        while ($fetch_category = mysqli_fetch_assoc($result_category)) {
                            $selected = (isset($_POST['select_cat']) && $_POST['select_cat'] == $fetch_category['category_name']) ? 'selected' : '';
                            echo "<option value='" . $fetch_category['category_name'] . "' $selected>" . $fetch_category['category_name'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </form>
    </div>

        <div class="product-container">
            <?php

            if(isset($_POST['select_cat'])){
                $cat_name=$_POST['select_cat'];
                $select_products="SELECT * FROM products WHERE category_name='$cat_name' AND status='deactive'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products))
                {
                    while($fetch_products=mysqli_fetch_assoc($result_products)){
            ?>

                    <form action="" method="post">
                        <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'] ?>">
                        <?php 
                        if($fetch_products['image'] != '' ){ ?>
 
                            <img src="../uploaded_files/<?php echo $fetch_products['image'] ?>" alt="" class="image">
                            <?php  } ?>

                            <div class="status" style="color: 
                            <?php 
                            if($fetch_products['status'] == 'active')
                            {
                                echo 'limegreen'; }else{
                                    echo 'coral';
                                } ?>">
                                <?php echo $fetch_products['status']; ?>
                                </div>

                            <div class="price"><?php echo $fetch_products['price']; ?> /-</div>
                                <div class="content">
                                    <img src="../image/shape-19.png" alt="shape">
                                    <div class="title">
                                    <h3><?php echo $fetch_products['name']; ?></h3>
                                    </div>
                                    <div class="view_product_btn">
                                        <a href="edit_product.php?id=<?php echo $fetch_products['id']; ?>" class="edit_btn">Edit </a>
                                        <button type="submit" name="delete" class="delete_btn" onclick="return confirm('confirm,delete this product')">Delete</button>
                                        <a href="read_product.php?post_id=<?php echo $fetch_products['id']; ?>" class="read_btn">Read</a>

                                    </div>
                                </div>
                            </form>

                            <?php
                        }
                }else{

                    echo '<div class="empty">
                    <p>No DeActive Products Added Yet! <br> <a href="add_product.php" class="btn" style="margin-top:1.5rem; ">Add Product</a></p>
                    </div>';
                }
            }else{ ?>
            <?php
                $select_products="SELECT * FROM products WHERE status='deactive'";
                $result_products=mysqli_query($conn,$select_products);
                if(mysqli_num_rows($result_products))
                {
                    while($fetch_products=mysqli_fetch_assoc($result_products)){
            ?>

                    <form action="" method="post">
                        <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'] ?>">
                        <?php 
                        if($fetch_products['image'] != '' ){ ?>
 
                            <img src="../uploaded_files/<?php echo $fetch_products['image'] ?>" alt="" class="image">
                            <?php  } ?>

                            <div class="status" style="color: 
                            <?php 
                            if($fetch_products['status'] == 'active')
                            {
                                echo 'limegreen'; }else{
                                    echo 'coral';
                                } ?>">
                                <?php echo $fetch_products['status']; ?>
                                </div>

                            <div class="price"><?php echo $fetch_products['price']; ?> /-</div>
                                <div class="content">
                                    <img src="../image/shape-19.png" alt="shape">
                                    <div class="title">
                                    <h3><?php echo $fetch_products['name']; ?></h3>
                                    </div>
                                    <div class="view_product_btn">
                                        <a href="edit_product.php?id=<?php echo $fetch_products['id']; ?>" class="edit_btn">Edit </a>
                                        <button type="submit" name="delete" class="delete_btn" onclick="return confirm('confirm,delete this product')">Delete</button>
                                        <a href="read_product.php?post_id=<?php echo $fetch_products['id']; ?>" class="read_btn">Read</a>

                                    </div>
                                </div>
                            </form>

                            <?php
                        }
                }else{

                    echo '<div class="empty">
                    <p>No DeActive Products Added Yet! <br> <a href="add_product.php" class="btn" style="margin-top:1.5rem; ">Add Product</a></p>
                    </div>';
                }

            }
            ?>
        </div>
    </div>
   </div> 


  <!-- Sweetalert Link -->
<script src="../js/sweetalert.min.js"></script>
    <?php include '../pages/alert.php' ?>
    <!-- Custom JS Link -->
    <script src="../js/admin_script.js"></script>  
</body>
</html>