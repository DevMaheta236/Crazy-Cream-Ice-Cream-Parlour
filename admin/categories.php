<?php

include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}

// delete category

if (isset($_GET['delete_id'])) 
{
  $delete_id=$_GET['delete_id'];

  $delete_category="DELETE FROM category WHERE id=$delete_id";
  $result_delete= mysqli_query($conn, $delete_category);
  if ($result_delete)
  {
    $success_msg[]="Category Deleted Successfully";
  }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Category Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
<div class="main-container8">
      <?php  include '../pages/header.php'; ?>

<section class="category-container">
    
            <div class="category_header">
                <h1>All Categories</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>
            <div class="sub-category-container">
              <div class="category-table">
                  <table class="cat-table">
                    <tr>
                      <th>Category Name</th>
                      <th>Action</th>
                    </tr>
                    
                    <?php
                    $select_category="SELECT * FROM category";
                    $result_category=mysqli_query($conn,$select_category);
                    if(mysqli_num_rows($result_category) > 0)
                    {
                      while($fetch_data=mysqli_fetch_assoc($result_category)){

                    ?>
                    <tr>
                          <td><?php echo $fetch_data['category_name']; ?></td>
                          <td>
                            <a href="edit_category.php?edit_id=<?php echo $fetch_data['id']; ?>" class="edit_cat">Edit</a>
                            <a href="categories.php?delete_id=<?php echo $fetch_data['id']; ?>" class="delete_cat" onclick="return confirm('Confirm,Delete This Category?')">Delete</a>
                          </td>
                    </tr>
                    <?php
                      }
                    }
                    ?>
                  </table>
              </div>
                    <div class="links">
                        <a href="insert_category.php" type="submit" class="submit-btn" style=" color:white;width: 95%;margin-left:50px; text-decoration:none;text-align:center">Add Category</a>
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