<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();
}

//Add Product to the Database AS Active

if(isset($_POST['publish'])){

    $id= unique_id();
    $name=$_POST['name'];
    $price=$_POST['price'];
    $keywords=$_POST['keywords'];
    $description=$_POST['description'];
    $category=$_POST['category'];
    $stock=$_POST['stock'];
    $status='active';

    $image = $_FILES['image']['name'];
    $image_size=$_FILES['image']['size'];
    $image_tmp_name=$_FILES['image']['tmp_name'];
    $image_folder='../uploaded_files/'.$image;

    $admin_image="SELECT * FROM products WHERE image='$image'";
    $result=mysqli_query($conn,$admin_image);

    if(isset($image)){
        if(mysqli_num_rows($result) > 0){
            $warning_msg[] = "Image Name Repeated";
        }else if($image_size > 2000000){
            $warning_msg[]="Image Size is too Large";
        }else{
            move_uploaded_file($image_tmp_name,$image_folder);
        }
    }else{
        $image="";
    }

    if(mysqli_num_rows($result) > 0 && $image != ""){
        $warning_msg[] = "Rename Your Image";
    }elseif(!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $warning_msg[] = 'Product Name Contains Only Letters and Spaces';
    }elseif(!preg_match("/^[a-zA-Z ,\-]+$/", $keywords)){
        $warning_msg[]='Product Keywords Contains only Letters,Spaces,Comma and Hyphan';
    }else{
            $insert_product="INSERT INTO products (id,name,price,image,stock,product_keywords,product_details,category_name,status) VALUES
            ($id,'$name','$price','$image',$stock,'$keywords','$description','$category','$status')";

            $result_query=mysqli_query($conn,$insert_product);
            if($result_query){
                        echo '<script>
                        alert("Product is Added Successfully");
                        window.location.href = "view_product.php";
                        </script>';
                        exit;
            }else{
                $warning_msg[]="Error!Product Not Inserted";
            }
        }
}

// Insert Product As Draft(Deactive)
if(isset($_POST['draft'])){

    $id= unique_id();
    $name=$_POST['name'];
    $price=$_POST['price'];
    $keywords=$_POST['keywords'];
    $description=$_POST['description'];
    $category=$_POST['category'];
    $stock=$_POST['stock'];
    $status='deactive';

    $image = $_FILES['image']['name'];
    $image_size=$_FILES['image']['size'];
    $image_tmp_name=$_FILES['image']['tmp_name'];
    $image_folder='../uploaded_files/'.$image;

    $admin_image="SELECT * FROM products WHERE image='$image'";
    $result=mysqli_query($conn,$admin_image);

    if(isset($image)){
        if(mysqli_num_rows($result) > 0){
            $warning_msg[] = "Image Name Repeated";
        }else if($image_size > 2000000){
            $warning_msg[]="Image Size is too Large";
        }else{
            move_uploaded_file($image_tmp_name,$image_folder);
        }
    }else{
        $image="";
    }

    if(mysqli_num_rows($result) > 0 && $image != null){
        $warning_msg[] = "Rename Your Image";
    }elseif(!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $warning_msg[] = 'Product Name Contains Only Letters and Spaces';
    }elseif(!preg_match("/^[a-zA-Z ,\-]+$/", $keywords)){
        $warning_msg[]='Product Keywords Contains only Letters,Spaces,Comma and Hyphan';
    }else{
            $insert_product="INSERT INTO products (id,name,price,image,stock,product_keywords,product_details,category_name,status) VALUES
            ($id,'$name','$price','$image',$stock,'$keywords','$description','$category','$status')";

            $result_query=mysqli_query($conn,$insert_product);
            if($result_query){
                        echo '<script>
                        alert("Product is Added as Draft Successfully");
                        window.location.href = "view_product.php";
                        </script>';
                        exit;
            }else{
                $warning_msg[]="Error!Product Not Inserted";
            }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Add Products</title>
     <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container1">
    <?php include '../pages/header.php'; ?>
            <div class="post-editor">
                <div class="heading">
                    <h2>Add Product</h2>
                    <img src="../image/separator-img.png" alt="separator">
                </div>
            <div class="container1">
            <form action="" enctype="multipart/form-data" method="post">
                <div class="p_name">
                    <label>Product Name *</label>
                    <input type="text" placeholder="Enter product name" name="name" maxlength="30" required>
                </div>
                <div class="p_price">
                    <label>Product price*</label>
                    <input type="number" placeholder="Enter product price" name="price" maxlength="10" min="0" required>
                </div>
                <div class="p_keywords">
                    <label>Product Keywords *</label>
                    <input type="text" placeholder="Enter product Keywords" name="keywords" required>
                </div>
                <div class="p_details">
                    <label>Product Detail *</label>
                    <textarea name="description" required placeholder="Add Product Description"></textarea>

                <div class="p_cat">
                    <label>--Select Category--</label>
                    <select name="category">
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
                <input type="number"  name="stock" maxlength="10" min="0" max="50" placeholder="Add product stock" required>
            </div>
             <div class="p_image">
                <label>Product Image*</label>
                <input type="file"  name="image" accept="image/*" required>
            </div>
            <div class="links">
                    <button type="submit" class="submit-btn" name="publish">Add Product</button>
                    <button type="submit" class="submit-btn" name="draft" >Save As Draft</button>
            </div>
        </form>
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