<?php

if(isset($_POST['add_to_cart'])){

    if($user_id != null){

        $id=unique_id();
        $product_id=$_POST['product_id'];


        $verify_cart="SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id";
        $result_verify=mysqli_query($conn,$verify_cart);

        $max_cart_items="SELECT * FROM cart WHERE user_id=$user_id";
        $result_cart_items=mysqli_query($conn,$max_cart_items);

        if(mysqli_num_rows($result_verify) > 0){
            $warning_msg[]="Product Already Exists in Your Cart";
        }elseif(mysqli_num_rows($result_cart_items) > 20){
            $warning_msg[]="Your Cart is Full";
        }elseif($user_id != null){
                $select_price="SELECT * FROM products WHERE id=$product_id LIMIT 1";
                $result_price=mysqli_query($conn,$select_price);
                $fetch_price=mysqli_fetch_assoc($result_price);
                $product_price=$fetch_price['price'];
                
                $insert_cart="INSERT INTO cart (id,user_id,product_id,price) VALUES ($id,$user_id,$product_id,'$product_price')";
                $result_insert=mysqli_query($conn,$insert_cart);

                if($result_insert){
                    $success_msg[]="Product Added to Cart";
                }else{
                    $warning_msg[]="Something is wrong! Product Not Added To Cart";
                }
        } 
    }else{
            header("Location: ./login.php");
            exit();
        }
}
?>