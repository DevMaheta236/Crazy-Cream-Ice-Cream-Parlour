<!-- Header -->

<header>
    <div class="logo">
        <img src="../image/logo.png" alt="logo">
    </div>
    <div class="right">
        <div class="fa fa-user" id="user-btn"></div>
        <div class="toggle-btn">
           <img src="../image/menu-icon.png" alt="menu-icon">
        </div>
    </div>
    <div class="profile-details">

        <?php

        $query1 = "SELECT * FROM admin WHERE id=$admin_id";
        $select_profile = mysqli_query($conn, $query1);

        if (mysqli_num_rows($select_profile) > 0) {
            $fetch_profile = mysqli_fetch_assoc($select_profile);
        ?>
            <div class="profile">
                <img src="../uploaded_files/<?php echo $fetch_profile['image']; ?>" class="logo-img" width="150">
                <p><?php echo $fetch_profile['name']; ?></p>
                <div class="flex-btn">
                    <a href="admin_logout.php" onclick="return confirm('Confirm,You are Loging out?');" class="btn">logout</a>
                </div>
            </div>
        <?php } ?>
    </div>
</header>


<!-- Sidebar -->

<div class="sidebar-container">
    <div class="sidebar">
        <?php

        $query2 = "SELECT * FROM admin WHERE id=$admin_id";
        $select_profile = mysqli_query($conn, $query2);

        if (mysqli_num_rows($select_profile) > 0) {
            $fetch_profile = mysqli_fetch_assoc($select_profile);
        ?>
            <div class="profile">
                <img src="../uploaded_files/<?php echo $fetch_profile['image']; ?>" alt="Profile" class="profile-img">
                <p><?php echo $fetch_profile['name']; ?></p>
            </div>
        <?php } ?>

        <h5>Menu</h5>
        <div class="navbar">
            <ul>
                <li><a href="dashboard.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="add_product.php"><i class="fa-solid fa-bag-shopping"></i>Add Product</a></li>
                <li><a href="view_product.php"><i class="fa-solid fa-eye"></i>View Products</a></li>
                <li><a href="user_accounts.php"><i class="fa fa-user"></i>Accounts</a></li>
                <li><a href="admin_logout.php" onclick="return confirm('Confirm,You are Loging out?');" class="btn">logout</a></li>
            </ul>
        </div>

        <h5>Find Us</h5>
        <div class="social">
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-linkedin"></i>
            <i class="fa-brands fa-twitter"></i>
        </div>
    </div>
</div>