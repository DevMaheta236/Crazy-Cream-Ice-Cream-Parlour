<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}

//Delete User

if(isset($_POST['delete_user'])){
    $delete_id=$_POST['delete_id'];
    $verify_delete="SELECT * FROM users WHERE user_id=$delete_id";
    $result_verify=mysqli_query($conn,$verify_delete);

    if(mysqli_num_rows($result_verify) > 0){

        $delete_user="DELETE FROM users WHERE user_id=$delete_id";
        $delete_result=mysqli_query($conn,$delete_user);
        $success_msg[]="User Deleted Successfully";
    }else{
        $warning_msg[]="User Already Deleted";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - User Account Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    
    <div class="main-container7">
        <?php  include '../pages/header.php'; ?>

        <section class="user-container">
            
            <div class="user_header">
                <h1>Registered Users</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>

            <div class="sub-wrapper">
                <?php
                $select_users="SELECT * FROM users";
                $result_users=mysqli_query($conn,$select_users);
                if(mysqli_num_rows($result_users) > 0){
                
                    while($fetch_users=mysqli_fetch_assoc($result_users)){

                    $user_id=$fetch_users['user_id'];
                ?>

                <div class="user-box">
                    <img src="../uploaded_files/<?php echo $fetch_users['image']; ?>" alt="User Image">
                    <p>User Id: <span><?php echo $user_id; ?></span></p>
                    <p>User Name: <span><?php echo $fetch_users['name']; ?></span></p>
                    <p>User Email: <span><?php echo $fetch_users['email']; ?></span></p>
                <form action="" method="post">
                    <input type="hidden" name="delete_id" value="<?php echo $fetch_users['user_id']; ?>">
                    <input type="submit" name="delete_user" value="Delete User" class="submit-btn" onclick="return confirm('Confirm You Want to Delete This User?')">
                </form>
            </div>
                <?php
                }
            }else{
                    echo '<div class="empty">
                    <p>No Users Registerd Yet! <br> <a href="dashboard.php" class="btn">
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