<?php
include 'pages/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
}
else{
    $user_id = null;
}

if(isset($_POST['send_message'])){

        $id=unique_id();
        $name=$_POST['name'];
        $email=$_POST['email'];
        $subject=$_POST['subject'];
        $message=$_POST['message'];

        $verify_message="SELECT * FROM message WHERE name='$name' AND email='$email' AND subject='$subject' AND message='$message'";
        $result_verify=mysqli_query($conn,$verify_message);

        if(mysqli_num_rows($result_verify) > 0){
            $warning_msg[]="You have Already Sent This Message";
        }elseif(!preg_match("/^[a-zA-Z ]+$/", $name)){
            $warning_msg[]="Name can contains only letters and spaces.";
        }elseif(!preg_match("/^[a-zA-Z \-]+$/", $subject)){
            $warning_msg[]="Subject Can contains only letters and spaces";
        }else{
            $insert_message="INSERT INTO message (id,name,email,subject,message) VALUES ($id,'$name','$email','$subject','$message')";
            $result_insert=mysqli_query($conn,$insert_message);
            if($result_insert){
                $success_msg[]="Message Sent Successfully";
            }else{
                $warning_msg[]="Something Went Wrong!Message is not Sent";
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crazy Cream - Contact Us Page</title>
    <link rel="stylesheet" href="css/user_style.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.min.css">
</head>
<body>

<?php include 'pages/user_header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Contact Us</h1>
        <p>Have any question or need support? Feel free to reach out to us.<br> Our team is here to help with any inquiries or assistance you need.</p>
        <span>
            <a href="index.php">Home</a>
            <i class="fa fa-arrow-right"></i>Contact Us
        </span>
    </div>
</div>
    
<div class="contact-us">
    <div class="heading">
        <h1>Contact Us </h1>
        <p>If you have any query fill out following form and we assure you,we will try our best to solve your query.</p>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <form action="" method="post" class="contact_us_form">
        <div class="input-field">
            <label>Name:<sup>*</sup></label>
            <input type="text" name="name" placeholder="Enter Your Name" class="box" maxlength="20" required>
        </div>
        <div class="input-field">
            <label>Email:<sup>*</sup></label>
            <input type="email" name="email" placeholder="Enter Your Email" class="box" required>
        </div>
       <div class="input-field">
            <label>Subject:<sup>*</sup></label>
            <input type="text" name="subject" placeholder="Reason..." class="box" maxlength="20" required>
        </div>
       <div class="input-field">
            <label>Message:<sup>*</sup></label>
            <textarea name="message" cols="30" rows="10" placeholder="Your Message..." class="box" required></textarea>
        </div>
        <button type="submit" name="send_message" class="btn">Send Message</button>
    </form>
</div>

<div class="address">
    <div class="heading">
        <h1>Our Contact Details</h1>
        <img src="image/separator-img.png" alt="separator">
    </div>
    <div class="box-container">
        <div class="box">
            <i class="fa fa-map"></i>
            <div>
                <h4>Address:</h4>
                <p>Block no.2,Near Rachna School <br> Swaminarayannagar,Surendranagar,363001</p>
            </div>
        </div>

        <div class="box">
            <i class="fa fa-phone"></i>
            <div>
                <h4>Phone Number:</h4>
                <p>+91 9033778003</p>
                <p>+91 9099958425</p>
            </div>
        </div>

        <div class="box">
            <i class="fa fa-envelope"></i>
            <div>
                <h4>Email:</h4>
                <p>devmaheta236@gmail.com</p>
                <p>kevalsheth@gmail.com</p>
            </div>
        </div>
    </div>
</div>

<?php include 'pages/footer.php'; ?>

<script src="js/user_script.js"></script>
<!-- Sweetalert Link -->
<script src="js/sweetalert.min.js"></script>
<?php include 'pages/alert.php' ?>

</body>
</html>
