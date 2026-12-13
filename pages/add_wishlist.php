<?php

if(isset($_POST['add_to_wishlist'])){
    if($user_id != null){
        $id=unique_id();
        $product_id=$_POST['product_id'];

        $verify_wishlist="SELECT * FROM wishlist WHERE user_id=$user_id AND product_id=$product_id";
        $result_verify=mysqli_query($conn,$verify_wishlist);

        $cart_num="SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id";
        $result_num=mysqli_query($conn,$cart_num);

        if(mysqli_num_rows($result_verify) > 0){
            $warning_msg[]="Product Already Exists in Your Wishlist";
        }elseif(mysqli_num_rows($result_num) > 0){
            $warning_msg[]="Product Already Exists in Your Cart";
        }elseif($user_id != null){
                $select_price="SELECT * FROM products WHERE id=$product_id LIMIT 1";
                $result_price=mysqli_query($conn,$select_price);
                $fetch_price=mysqli_fetch_assoc($result_price);
                $product_price=$fetch_price['price'];
                
                $insert_wishlist="INSERT INTO wishlist (id,user_id,product_id,price) VALUES ($id,$user_id,$product_id,'$product_price')";
                $result_insert=mysqli_query($conn,$insert_wishlist);

                if($result_insert){
                    $success_msg[]="Product Added to Wishlist";
                }else{
                    $warning_msg[]="Something is wrong! Product Not Added To Wishlist";
                }
        } 
    }else{
            header("Location: ./login.php");
            exit();
    }
}
?>