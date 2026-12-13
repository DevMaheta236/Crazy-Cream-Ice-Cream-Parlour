<?php

include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}

// Retive the category name from the id

if(isset($_GET['edit_id'])){

    $get_id=$_GET['edit_id'];

    $select_category="SELECT * FROM category WHERE id=$get_id";
    $result_category=mysqli_query($conn,$select_category);

    $fetch_category=mysqli_fetch_assoc($result_category);
    $cat_name=$fetch_category['category_name'];

}

// Upadate Category

if(isset($_POST['update_btn'])){

    $cat_title=$_POST['name'];
    $get_id = $_POST['edit_id'];

        if((!preg_match("/^[a-zA-Z ]+$/", $cat_title))){
        $warning_msg[]="Category Name Can Contains Only Letters and Spaces";
        }else{
            $update_category="UPDATE category SET category_name='$cat_title' WHERE id=$get_id";
            $result_update=mysqli_query($conn,$update_category);

            if($result_update){
                echo '<script>
                alert("Category Updated Successfully.");
                window.location.href = "categories.php";
                </script>';
                exit;
            }else{
                $warning_msg[]="Something went wrong!Category not Updated";
            }
        }
    }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Edit Category Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container1">
                <?php include '../pages/header.php'; ?>

        <section class="category-container">            
            <div class="category_header">
                <h1>Edit Category</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>

            <div class="container1">
                <form action="" method="post">
                    
                <input type="hidden" name="edit_id" value="<?php echo $get_id; ?>">
                
                    <div class="cat_name">
                        <label>Category Name</label>
                        <input type="text" placeholder="Enter Category Name" name="name" value="<?php echo $cat_name; ?>" maxlength="30" required>
                    </div>
                    <div class="links">
                    <button class="submit-btn" type="submit" name="update_btn" style="color:white;">Update Category</button>
                    </div>
                </form>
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