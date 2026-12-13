<div class="products">

    <!-- Display Products -->
    <div class="box-container">
        <?php

            $select_products = "SELECT * FROM products WHERE status='active' AND image LIKE '%_co%'  LIMIT 6";
            $result_products = mysqli_query($conn, $select_products);

            if (mysqli_num_rows($result_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($result_products)) {
                    ?>
                    <form action="" method="post" class="product_form 
                    <?php  if($fetch_products['stock'] == 0){ echo 'disabled'; } ?>">
                        <img src="uploaded_files/<?php echo $fetch_products['image']; ?>" class="image">

                        <?php if ($fetch_products['stock'] == 0) { ?>
                            <span class="stock" style="color: red;">Out Of Stock</span>
                        <?php } elseif ($fetch_products['stock'] <= 5) { ?>
                            <span class="stock" style="color: red;">Hurry, Only <?php echo $fetch_products['stock']; ?> Left!</span>
                        <?php } else { ?>
                            <span class="stock" style="color: green;">In Stock</span>
                        <?php } ?>

                        <div class="content">
                            <img src="image/shape-19.png" alt="shape">
                            <div class="button">
                                <div>
                                    <h3 class="name"><?php echo $fetch_products['name']; ?></h3>
                                </div>
                                <div>
                                    <button type="submit" name="add_to_cart"><i class="fa fa-shopping-cart"></i></button>
                                    <button type="submit" name="add_to_wishlist"><i class="fa fa-heart"></i></button>
                                    <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>"
                                       class="fa fa-eye"></a>
                                </div>
                            </div>
                            <p class="price"><i class="fa fa-indian-rupee"></i>  <?php echo $fetch_products['price']; ?></p>
                            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                            <div class="menu-btn">
                                <a href="checkout.php?get_id=<?php echo $fetch_products['id']; ?>" class="btn1">Buy Now</a>
                            </div>
                        </div>
                    </form>
                    <?php
                }
            } else {
                echo '<div class="empty"><p>No Products Available Now!</p></div>';
            }