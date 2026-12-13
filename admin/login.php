<?php
include '../pages/connect.php';

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $pass = $_POST['pass'];

    // Prepare the SQL query

     $hashed_pass = md5($pass);
     $query = "SELECT * FROM admin WHERE email = '$email' AND password = '$hashed_pass'";
     $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Set a cookie for 30 days
        setcookie('admin_id', $row['id'], time() + (60 * 60 * 24 * 30), '/');
        
        // Redirect to dashboard
        header('Location: dashboard.php');
        exit;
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
    <title>Crazy Cream - Login Page</title>
    <link rel="stylesheet" href="../css/admin_style.css">
    <link rel="stylesheet" href="../fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body class="main">
     <div class="container">
        <h2>LogIn Page</h2>
        <form action="" method="post">
                <div class="field full-width">
                    <label>Your Email *</label>
                    <input type="email" placeholder="Enter your email" name="email" required>
                </div>
                <div class="field full-width">
                    <label>Your Password *</label>
                    <input type="password" placeholder="Enter your password" name="pass" maxlength="10" required>
                </div>
            <button class="submit-btn" name="submit">Login Now</button>
        </form>
    </div>


 <!-- Sweetalert Link -->
<script src="../js/sweetalert.min.js"></script>
    <?php include '../pages/alert.php' ?>
</body>
</html>