<?php

include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}

// Insert Category

if(isset($_POST['insert_btn'])){

  $id=unique_id();
  $category_name=$_POST['name'];

  // Check if category is already exists
  $select_category="SELECT * FROM category WHERE category_name='$category_name'";
  $result_category=mysqli_query($conn,$select_category);

  if(mysqli_num_rows($result_category) > 0){

    $warning_msg[]="Category is Already Exists";
  }elseif(!preg_match("/^[a-zA-Z ]+$/", $category_name)){
        $warning_msg[]="Category Name Can Contains Only Letters and Spaces";
  }else{
    //Insert Category
    $insert_category="INSERT INTO category (id,category_name) 
                      VALUES($id,'$category_name')";
    $result_insert=mysqli_query($conn,$insert_category);

    if($result_insert){
          echo '<script>
          alert("Category is Added Successfully");
          window.location.href = "categories.php";
          </script>';
          exit;
    }else{
      $warning_msg[]="Something went wrong!Category Not Inserted";
    }
  }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crazy Cream - Insert Category</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container1">
      
        <section class="category-container">

              <?php include '../pages/header.php'; ?>
    
            <div class="category_header">
                <h1>Add Category</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>

            <div class="container1">
              <form action="" method="post">
                <div class="cat_name">
                    <label>Category Name *</label>
                    <input type="text" placeholder="Enter Category Name" name="name" maxlength="30" required>
                </div>
                <div class="links">
                  <button class="submit-btn" type="submit" name="insert_btn" style="color:white;">Add Category</button>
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