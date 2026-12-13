<?php
include 'pages/connect.php';


if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $pass = $_POST['pass'];

    // Prepare the SQL query

     $hashed_pass = md5($pass);
     $select_user = "SELECT * FROM users WHERE email = '$email' AND password = '$hashed_pass'";
     $result_user = mysqli_query($conn, $select_user);

    if (mysqli_num_rows($result_user) > 0) {
        $fetch_data = mysqli_fetch_assoc($result_user);
        
        // Set a cookie for 30 days
        setcookie('user_id', $fetch_data['user_id'], time() + (60 * 60 * 24 * 30), '/');
        
        // Redirect to dashboard
        header('Location: index.php');
        exit();
    } else {
        $warning_msg[] = 'Incorrect Email or Password';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - User Login Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>
    
<div class="banner">
    <div class="detail">
        <h1>LogIn Page</h1>
        <p>Please LogIn to access your account and enjoy all the features <br> our site has to offer. If you don't have an account yet, feel free to Sign Up!</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>LogIn Page
        </span>
    </div>
</div>


     <div class="form-container">
        <h2>LogIn Page</h2>
        <form action="" method="post" class="login">
                <div class="field full-width">
                    <label>Your Email *</label>
                    <input type="email" placeholder="Enter your email" name="email" required class="input-box">
                </div>
                <div class="field full-width">
                    <label>Your Password *</label>
                    <input type="password" placeholder="Enter your password" name="pass" required class="input-box" maxlength="10">
                </div>
            <div class="link-text">
                Don't Have An Account? <a href="register.php">Register Now</a>
            </div>
            <button class="submit-btn" name="submit">Login Now</button>
        </form>
    </div>


<!-- Custom JS Link -->
<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>

</body>
</html>