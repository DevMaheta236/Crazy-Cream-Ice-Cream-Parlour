<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {

$admin_id = $_COOKIE['admin_id'];

} else {

$admin_id = '';
header('Location: login.php');
exit();

}

// Delete Message From The Database

if(isset($_POST['delete_msg'])){
    $delete_id=$_POST['delete_id'];
    $verify_delete="SELECT * FROM message WHERE id=$delete_id";
    $result_verify=mysqli_query($conn,$verify_delete);

    if(mysqli_num_rows($result_verify) > 0){
        $delete_msg="DELETE FROM message WHERE id=$delete_id";
        $delete_result=mysqli_query($conn,$delete_msg);
        $success_msg[]="Message Deleted Successfully";
    }else{
        $warning_msg[]="Message Already Deleted";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Admin Message Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container5">
        <?php include'../pages/header.php';  ?>
        <section class="message-container">
        <div class="message_header">
            <h1>Unread Messages</h1>
            <img src="../image/separator-img.png" alt="separator">
        </div>

        <div class="message-sub-wrapper">
            <?php
            $select_message="SELECT * FROM message";
            $result_message=mysqli_query($conn,$select_message);

            if(mysqli_num_rows($result_message) > 0){
                while($fetch_message=mysqli_fetch_assoc($result_message)){
                ?>
            <div class="message-box">
                <h3><?php echo $fetch_message['name']; ?></h3>
                <h4><?php echo $fetch_message['subject']; ?></h4>
                <p style="margin-top: 10px;"><?php echo $fetch_message['message']; ?></p>
                <form action="" method="post">
                    <input type="hidden" name="delete_id" value="<?php echo $fetch_message['id']; ?>">
                    <input type="submit" name="delete_msg" value="Delete Message" class="submit-btn" onclick="return confirm('Confirm You Want to Delete This Message')">
                </form>
            </div>
            <?php
                }
            }else{
                    echo '<div class="empty">
                    <p>No Unread Message Yet! <br> <a href="dashboard.php" class="btn">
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