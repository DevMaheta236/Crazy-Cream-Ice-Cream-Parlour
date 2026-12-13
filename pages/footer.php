<?php
if(isset($_POST['subscribe'])){
    $success_msg[]="You Subscribed Successfully";
}
?>


<div class="newsletter">
    <div class="content">
        <span>Get Latest Crazy Cream Ice-Cream Updates</span>
        <h3>Subscribe Our Newsletter</h3>
        <p>Stay Updates with our  latest flavors,exclusive offers and exciting <br> events delivered straight to your inbox.Join Us Today!</p>
        <form action="" method="post">
            <div class="input-field">
                <input type="email" name="email" placeholder="Enter Your Email" required>
                <button class="btn" name="subscribe">Subscribe</button>
            </div>
        </form>
    </div>
</div>

<footer>
    <div class="content">
        <div class="box">
            <img src="image/logo.png" alt="logo" style="width: 130px;">
            <p>We're Always looking for Creative Mind to help us craft the perfect ice-cream.Join out team today!</p>
            <a href="contact_us.php" class="btn">Contact Now</a>
        </div>

        <div class="box">
            <h3>My Account</h3>
            <a href="update_profile.php"><i class="fa fa-chevron-right"></i>Update Profile</a>
            <a href="orders.php"><i class="fa fa-chevron-right"></i>Order History</a>
            <a href="wishlist.php"><i class="fa fa-chevron-right"></i>Wishlist</a>
            <a href="cart.php"><i class="fa fa-chevron-right"></i>My Cart</a>
        </div>

        <div class="box">
            <h3>Information</h3>
            <a href="about_us.php"><i class="fa fa-chevron-right"></i>About Us</a>
            <a href="#"><i class="fa fa-chevron-right"></i>Privacy Policy</a>
            <a href="#"><i class="fa fa-chevron-right"></i>Terms & Conditions</a>
        </div>
        <div class="box">
            <h3>Contact Us</h3>
            <p><i class="fa fa-phone"></i>+91 9099958425</p>
            <p><i class="fa fa-envelope"></i>devmaheta236@gmail.com</p>
            <p><i class='fa-solid fa-location-dot'></i>Surendranagar,Gujarat</p>
            <div class="icons">
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-linkedin"></i>
            <i class="fa-brands fa-twitter"></i>
            </div>
        </div>
    </div>
    <div class="bottom">
        <p>©Copyright 2025,All right reserved</p>
    </div>
</footer>