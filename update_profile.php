<?php
include 'pages/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
}
else{
    $user_id = null;
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {

    // Fetch existing user data
    $select_user = "SELECT * FROM users WHERE user_id=$user_id LIMIT 1";
    $result_user = mysqli_query($conn, $select_user);
    $fetch_user = mysqli_fetch_assoc($result_user);

    $prev_pass = $fetch_user['password'];
    $prev_image = $fetch_user['image'];

    $name = $_POST['name'];
    $email = $_POST['email'];

    // Update Name
    if (!empty($name)) {
       if(!preg_match("/^[a-zA-Z ]+$/", $name)){
            $warning_msg[]="Name Can Contains only Letters and Spaces.";
       }else{
            $update_name = "UPDATE users SET name='$name' WHERE user_id=$user_id";
            mysqli_query($conn, $update_name);
            $success_msg[] = "Name updated successfully.";
       }
    }


    // Update Email
    if (!empty($email) && $email != $fetch_user['email']) {
        $check_email = "SELECT user_id FROM users WHERE email='$email' AND user_id != $user_id";
        $result_email = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($result_email) > 0) {
            $warning_msg[] = "Email already exists.";
        } else {
            $update_email = "UPDATE users SET email='$email' WHERE user_id=$user_id";
            mysqli_query($conn, $update_email);
            $success_msg[] = "Email updated successfully.";
        }
    }

    // Update Image
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_files/' . $image;

        if ($image_size > 2000000) {
            $warning_msg[] = "Image size is too large.";
        } else {
            $update_image = "UPDATE users SET image='$image' WHERE user_id=$user_id";
            mysqli_query($conn, $update_image);
            move_uploaded_file($image_tmp_name, $image_folder);

            if (!empty($prev_image) && $prev_image != $image && file_exists('uploaded_files/' . $prev_image)) {
                unlink('uploaded_files/' . $prev_image);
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
            $update_password = "UPDATE users SET password='$hash_pass' WHERE user_id=$user_id";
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
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    
    <?php include 'pages/user_header.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>Update Profile</h1>
            <p>Keep your account information up to date.Edit your personal details to <br> ensure accurate and seamless service whenever you interect with your platform.</p>
            <span>
                <a href="index.php">Home</a>
                <i class="fa fa-arrow-right"></i>Update Profile
        </span>
    </div>
</div>

    <section class="update_profile_form">
            <div class="form_head">
                <h1>Update Profile Details</h1>
                <img src="image/separator-img.png" alt="separator">
            </div>

            <form action="" enctype="multipart/form-data"  method="post" class="profile_form">
                <div class="img-box">
                    <img src="uploaded_files/<?php echo $fetch_profile['image']; ?>">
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

<?php include 'pages/footer.php'; ?>

<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>
</body>
</html>