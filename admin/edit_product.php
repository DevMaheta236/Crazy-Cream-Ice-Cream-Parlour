<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();
}

// Retrieve product id from the form

if(isset($_POST['product_id'])){
    $product_id=$_POST['product_id'];
}else if(isset($_GET['id'])){
    $product_id=$_GET['id'];
}else{
    $product_id='';
}

//Edit Product

if(isset($_POST['update'])){

    $name=$_POST['name'];
    $price=$_POST['price'];
    $keywords=$_POST['keywords'];
    $description=$_POST['description'];
    $category=$_POST['category'];
    $stock=$_POST['stock'];
    $status=$_POST['select_status'];

        if(!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $warning_msg[] = 'Product Name Contains Only Letters and Spaces';
        }elseif(!preg_match("/^[a-zA-Z ,\-]+$/", $keywords)){
        $warning_msg[]='Product Keywords Contains only Letters,Spaces,Comma and Hyphan';
        }else{
            $update_product = "UPDATE products SET name='$name', price='$price', product_keywords='$keywords',product_details='$description', stock=$stock, status='$status', category_name='$category' WHERE id=$product_id";

            $result_update=mysqli_query($conn,$update_product);
            if ($result_update) {
                        echo '<script>
                        alert("Product is Updated Successfully");
                        window.location.href = "view_product.php";
                        </script>';
                        exit;
            } else {
            $warning_msg[] = "Product Not Updated.";
            }
        }


// Handle Image Update
    $old_image=$_POST['old_image'];
    $image = $_FILES['image']['name'];
    $image_size=$_FILES['image']['size'];
    $image_tmp_name=$_FILES['image']['tmp_name'];
    $image_folder='../uploaded_files/'.$image;

    $admin_image="SELECT * FROM products WHERE image='$image'";
    $result=mysqli_query($conn,$admin_image);

    if(!empty($image)){
        if($image_size > 2000000){
            $warning_msg[]="Image Size is too Large";
        }elseif(mysqli_num_rows($result) > 0 && $image != ''){
            $warning_msg[]="Please Rename Your Image to Avoid Conflict";
        }else{
            $update_image="UPDATE products SET image='$image' WHERE id=$product_id";
            $result_image=mysqli_query($conn,$update_image);

            move_uploaded_file($image_tmp_name,$image_folder);

            //Remove the old image if it is different and not empty
            if($old_image != $image && !empty($old_image)){
                    unlink('../uploaded_files/' . $old_image);
            }
            $success_msg[]="Image Updated Successfully";
        }
    }
}

// Delete Image
if(isset($_POST['delete_image'])){
    $product_id=$_POST['product_id'];

    // Fetch Product Details Including the image
    $delete_image="SELECT image FROM products WHERE id=$product_id";
    $result_delete=mysqli_query($conn,$delete_image);
    $fetch_image=mysqli_fetch_assoc($result_delete);

    if($fetch_image && !empty($fetch_image['image'])){
        unlink('../uploaded_files/' . $fetch_image['image']);

            $update_image="UPDATE products SET image='' WHERE id=$product_id";
            $result_image=mysqli_query($conn,$update_image);

            $success_msg[]="Image Deleted Successfully";
    }
    
}

//Delete Product
if(isset($_POST['delete_product'])){
    $product_id=$_POST['product_id'];
    $delete_img="SELECT * FROM products WHERE id=$product_id";
    $result_del=mysqli_query($conn,$delete_img);
    $fetch_delete_image=mysqli_fetch_assoc($result_del);

    if($fetch_delete_image['image'] != ''){
        unlink('../uploaded_files/' . $fetch_delete_image['image']);
    }
    
    $delete_product="DELETE FROM products WHERE id=$product_id";
    $delete_result=mysqli_query($conn,$delete_product);

    if($delete_result){
        header('Location: view_product.php');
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
    <title>Crazy Cream - Edit Product</title>
     <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container1">
    <?php include '../pages/header.php'; ?>
            <div class="post-editor">
                <div class="heading">
                    <h2>Edit Product</h2>
                    <img src="../image/separator-img.png" alt="separator">
                </div>
        <div class="edit_product_container">
            <?php

            $product_id=$_GET['id'];
            $select_product="SELECT * FROM products WHERE id=$product_id";
            $result_product=mysqli_query($conn,$select_product);
            if (mysqli_num_rows($result_product) > 0) {
                while ($fetch_product=mysqli_fetch_assoc($result_product)) {
            ?>
            <div class="container1">
                <form action="" enctype="multipart/form-data" method="post">
                <input type="hidden" name="old_image" value="<?php echo $fetch_product['image']; ?>">
                <input type="hidden" name="product_id" value="<?php echo $fetch_product['id'] ?>">

                <div class="product_status">
                    <label>Product Status*</label>
                    <select name="select_status">
                        <option value="<?php echo $fetch_product['status']; ?>" selected><?php echo $fetch_product['status']; ?></option>
                        <option value="active">active</option>
                        <option value="deactive">deactive</option>
                    </select>
                </div>

                <div class="p_name">
                    <label>Product Name*</label>
                    <input type="text" name="name" value="<?php echo $fetch_product['name'] ?>" maxlength="30" required>
                </div>
                <div class="p_price">
                    <label>Product price*</label>
                    <input type="number" name="price" value="<?php echo $fetch_product['price'] ?>" maxlength="10" min="0"  required>
                </div>
                <div class="p_keywords">
                    <label>Product Keywords*</label>
                    <input type="text" name="keywords" value="<?php echo $fetch_product['product_keywords']; ?>" required>
                </div>
                <div class="p_details">
                    <label>Product Detail*</label>
                    <textarea name="description" rows="5" cols="30" required>
                        <?php echo $fetch_product['product_details']; ?>
                    </textarea>

                <div class="p_cat">
                    <label>--Select Category--</label>
                    <select name="category">
                            
                            <option value="<?php echo $fetch_product['category_name']; ?>" selected><?php echo $fetch_product['category_name']; ?></option>

                            <?php
                            $select_category="SELECT * FROM category";
                            $result_category=mysqli_query($conn,$select_category);
                            if(mysqli_num_rows($result_category) > 0){
                                while($fetch_category=mysqli_fetch_assoc($result_category)){
                            ?>
                            <option value="<?php echo $fetch_category['category_name']; ?>"><?php echo $fetch_category['category_name']; ?> </option>
                            <?php
                                }
                            }
                            ?>
                    </select>
                </div>
            <div class="p_stock">
                <label>Product Stock*</label>
                <input type="number"  name="stock" value="<?php echo $fetch_product['stock']; ?>"  maxlength="10" min="0" max="50" required>
            </div>
             <div class="p_image">
                <label>Product Image*</label>
                <input type="file"  name="image" accept="image/*">
                <?php
                if ($fetch_product['image'] != '') {
                ?>
                  <img src="../uploaded_files/<?php echo $fetch_product['image']?>">
                  <div class="links">
                    <input type="submit" value="Delete Image" name="delete_image" class="submit-btn">
                    <a href="view_product.php" class="submit-btn" style="text-decoration: none;text-align:center">Go Back</a>
                  </div>
                  <?php
                    }
                    ?>
            </div>
            <div class="links">
                    <button type="submit" class="submit-btn" name="update">Update Product</button>
                    <button type="submit" class="submit-btn" name="delete_product" onclick="return confirm('confirm,delete this product')">Delete Product</button>
            </div>
        </form>
    <?php
        }
    }else{
        ?>

        <div class="empty">
           <p>No Product Added Yet!</p> 
        </div>
        <?php
    }
    ?>
        </div>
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