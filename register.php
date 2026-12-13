<?php
include 'pages/connect.php';


if (isset($_POST['submit'])) {
    $id = unique_id();
    $name = $_POST['name'];
    $pass = $_POST['pass'];
    $email = $_POST['email'];
    $cpass = $_POST['cpass'];
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_files/' . $image;

    // Check if user already exists
    $select_user = "SELECT * FROM users WHERE email = '$email'";
    $result_user = mysqli_query($conn, $select_user);

    if (mysqli_num_rows($result_user) > 0) {
        $warning_msg[] = 'Email already exists';
    } else {
        if ($pass !== $cpass) {
            $warning_msg[] = 'Confirm password does not match!';
        }elseif(!preg_match("/^[a-zA-Z ]+$/", $name)){
                $warning_msg[]='Name can contains only letters and spaces.';
        }else {
    
            $hashed_password = md5($pass);

            $insert_user = "INSERT INTO users (user_id, name, email, password, image) 
                             VALUES ($id, '$name', '$email', '$hashed_password', '$image')";
            $insert_result = mysqli_query($conn, $insert_user);

            if ($insert_result) {

                move_uploaded_file($image_tmp_name, $image_folder);
                        echo '<script>
                        alert("Thanks for Registration! Now you can Login to our website and can order your favourite ice cream.");
                        window.location.href = "login.php";
                        </script>';
                        exit;

            } else {
                $error_msg[] = 'Registration failed';
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crazy Cream - User Register Form</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<div class="banner">
    <div class="detail">
        <h1>Register Page</h1>
        <p>Join us today to get access to exclusive offers, features, and more. It's quick and <br> easy to create an account, and you'll be able to enjoy all the benefits we have to offer.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Register Page
        </span>
    </div>
</div>

    <div class="form-container">
        <h2>Register Now</h2>
        <form action="" enctype="multipart/form-data" method="post" class="register">
            <div class="row">
                <div class="field">
                    <label>Your Name *</label>
                    <input type="text" placeholder="Enter your name" name="name" required class="input-box" maxlength="30">
                </div>
                <div class="field">
                    <label>Your Password *</label>
                    <input type="password" placeholder="Enter your password" name="pass" required class="input-box" maxlength="10">
                </div>
            </div>
            <div class="row">
                <div class="field">
                    <label>Your Email *</label>
                    <input type="email" placeholder="Enter your email" name="email" required class="input-box">
                </div>
                <div class="field">
                    <label>Confirm Password *</label>
                    <input type="password" placeholder="Confirm your password" name="cpass" required class="input-box" maxlength="10">
                </div>
            </div>
            <div class="field full-width">
                <label>Your Picture *</label>
                <input type="file" accept="image/*" name="image" required class="input-box">
            </div>
            <div class="link-text">
                Already Have An Account? <a href="login.php">Login Now</a>
            </div>
            <button class="submit-btn" name="submit">Register Now</button>
        </form>
    </div>

<!-- Custom JS Link -->
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>
</body>
</html>