<?php
include '../pages/connect.php';

if(isset($_COOKIE['admin_id'])) {
$admin_id = $_COOKIE['admin_id'];
} else {
$admin_id = '';
header('Location: login.php');
exit();
}

if (isset($_POST['submit'])) {

    // Fetch existing admin data
    $select_admin = "SELECT * FROM admin WHERE id=$admin_id LIMIT 1";
    $result_admin = mysqli_query($conn, $select_admin);
    $fetch_admin = mysqli_fetch_assoc($result_admin);

    $prev_pass = $fetch_admin['password'];
    $prev_image = $fetch_admin['image'];

    // Sanitize inputs
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Update Name
    if (!empty(trim($name))) {
        if((!preg_match("/^[a-zA-Z ]+$/", $name))){
            $warning_msg[]="Name Can Contains Only Letters and Spaces.";
        }else{
            $update_name = "UPDATE admin SET name='$name' WHERE id=$admin_id";
            mysqli_query($conn, $update_name);
            $success_msg[] = "Name updated successfully.";
        }
    }

    // Update Email
    if (!empty($email) && $email != $fetch_admin['email']) {
        $check_email = "SELECT id FROM admin WHERE email='$email' AND id != $admin_id";
        $result_email = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($result_email) > 0) {
            $warning_msg[] = "Email already exists.";
        } else {
            $update_email = "UPDATE admin SET email='$email' WHERE id=$admin_id";
            mysqli_query($conn, $update_email);
            $success_msg[] = "Email updated successfully.";
        }
    }

    // Update Image
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $image;

        if ($image_size > 2000000) {
            $warning_msg[] = "Image size is too large.";
        } else {
            $update_image = "UPDATE admin SET image='$image' WHERE id=$admin_id";
            mysqli_query($conn, $update_image);
            move_uploaded_file($image_tmp_name, $image_folder);

            if (!empty($prev_image) && $prev_image != $image && file_exists('../uploaded_files/' . $prev_image)) {
                unlink('../uploaded_files/' . $prev_image);
            }

            $success_msg[] = "Image updated successfully.";
        }
    }

    // Update Password
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $con_pass = $_POST['con_pass'];

    if (!empty($old_pass) || !empty($new_pass) || !empty($con_pass)) {
        $old_pass_md5 = md5($old_pass);

        if ($old_pass_md5 != $prev_pass) {
            $warning_msg[] = "Old password does not match.";
        } elseif ($new_pass != $con_pass) {
            $warning_msg[] = "New and confirm passwords do not match.";
        } elseif (empty($new_pass)) {
            $warning_msg[] = "Please enter a new password.";
        } else {
            $hash_pass = md5($con_pass);
            $update_password = "UPDATE admin SET password='$hash_pass' WHERE id=$admin_id";
            mysqli_query($conn, $update_password);
            $success_msg[] = "Password updated successfully.";
        }
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Update Profile Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    <div class="main-container4">
        <?php include '../pages/header.php';  ?>
        <section class="update_profile_form">
            <div class="form_head">
                <h1>Update Profile Details</h1>
                <img src="../image/separator-img.png" alt="separator">
            </div>

            <form action="" enctype="multipart/form-data"  method="post" class="profile_form">
                <div class="img-box">
                    <img src="../uploaded_files/<?php echo $fetch_profile['image']; ?>">
                </div>
    <div class="flex_details">
        <div class="col_1">
            <div class="input_f1">
                <label>Your Name:<span>*</span></label>
                <input type="text" name="name" placeholder="Enter Your Name" value="<?php echo $fetch_profile['name']; ?>" maxlength="30" class="input_name" required>
            </div>
            <div class="input_f2">
                <label for="">Your Email:<span>*</span></label>
                <input type="email" name="email" placeholder="Enter Your Email" value="<?php echo $fetch_profile['email']; ?>" class="input_email" required>
            </div>
            <div class="input_f3">
                <label for="">Your Picture: <span>*</span></label>
                <input type="file" name="image" accept="image/*" class="input_file">
            </div>
        </div>
        <div class="col_2">
            <div class="input_f4">
                <label for="">Old Password:<span>*</span></label>
                <input type="password" name="old_pass" placeholder= "Enter Your Old Password" class="input_pass" maxlength="10">
            </div>
            <div class="input_f5">
                <label for="">New Password:<span>*</span></label>
                <input type="password" name="new_pass" placeholder= "Enter Your New Password" class="input_newpass" maxlength="10">
            </div>
            <div class="input_f6">
                <label for="">Confirm Password:<span>*</span></label>
                <input type="password" name="con_pass" placeholder= "Confirm Your Password" class="input_conpass" maxlength="10">
            </div>
        </div>
    </div>
    <input type="submit" name="submit" value="Update Profile" class="profile_btn">
</form>
</section>
</div>

 <!-- Sweetalert Link -->
<script src="../js/sweetalert.min.js"></script>
<?php include '../pages/alert.php' ?>
<!-- Custom JS Link -->
<script src="../js/admin_script.js"></script>
</body>
</html>