<header class="header">
    <section class="flex">
        <a href="home.php" class="logo">
            <img src="image/logo.png" alt="logo" width="130px">
        </a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="about_us.php">About Us</a>
            <a href="menu.php">Shop</a>
            <a href="orders.php">Orders</a>
            <a href="contact_us.php">Contact Us</a>
        </nav>
        <form action="search_product.php" method="post" class="search-form">
            <input type="text" name="search_product" placeholder="Search Product..." maxlength="20"  required>
            <button type="submit" id="search_product_btn">
                <i class="fa fa-search"></i>
            </button>
        </form>
        <div class="icons">
            <div class="fa fa-list" id="menu-btn"></div>
            <div class="fa fa-search" id="search-btn"></div>
            <?php
                $count_wishlist_item = "SELECT * FROM wishlist WHERE user_id=$user_id";
                $result_count = mysqli_query($conn, $count_wishlist_item);

                if($result_count){
                    $total_wishlist_items = mysqli_num_rows($result_count);
                } else {
                    $total_wishlist_items = 0; 
                }
            ?>
            <a href="wishlist.php">
                <i class="fa fa-heart"></i>
                <sup><?php echo $total_wishlist_items; ?></sup>
            </a>

            <?php
                $count_cart_item = "SELECT * FROM cart WHERE user_id=$user_id";
                $result_cart_count = mysqli_query($conn, $count_cart_item);

                if($result_cart_count){
                    $total_cart_items = mysqli_num_rows($result_cart_count);
                } else {
                    $total_cart_items = 0;
                }

            ?>

            <a href="cart.php">
                <i class="fa fa-shopping-cart"></i>
                <sup><?php echo $total_cart_items; ?></sup>
            </a>
            
            <div class="fa fa-user" id="user-btn"></div>
        </div>

        <div class="profile-detail">
            <?php
            $select_profile="SELECT * FROM users WHERE user_id=$user_id";
            $result_profile=mysqli_query($conn,$select_profile);

            if($result_profile && mysqli_num_rows($result_profile) > 0){
                $fetch_profile=mysqli_fetch_assoc($result_profile);
            ?>

            <img src="uploaded_files/<?php echo $fetch_profile['image']; ?>" alt="Profile Image">
            <h3 style="margin-bottom: 1rem;"><?php echo $fetch_profile['name']; ?></h3>
            <div class="flex-btn">
                <a href="update_profile.php" class="btn">Update Profile</a>
                <a href="./pages/user_logout.php" onclick="return confirm('Logout From This Website?');" class="btn">Logout</a>
            </div>

            <?php
            }else{
            ?>

            <h3 style="margin-bottom: 1rem;">Please Login or Register</h3>
            <div class="flex-btn">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn">Register</a>
            </div>

            <?php
            }
            ?>

        </div>
    </section>
</header>