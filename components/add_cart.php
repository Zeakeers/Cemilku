<?php

if(isset($_POST['add_to_cart'])){

   if($user_id == ''){
      header('location:login.php');
   }else{

      $pid = $_POST['id_products'];
      $pid = filter_var($pid, FILTER_SANITIZE_STRING);
      $name = $_POST['name_products'];
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      $price = $_POST['price'];
      $price = filter_var($price, FILTER_SANITIZE_STRING);
      $image = $_POST['image'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $qty = $_POST['qty'];
      $qty = filter_var($qty, FILTER_SANITIZE_STRING);
      $sub_total = $_POST['sub'];
      $sub_total = filter_var($sub_total, FILTER_SANITIZE_STRING);
      

      $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name_products = ? AND id_users = ?");
      $check_cart_numbers->execute([$name, $user_id]);
      $sub_total1 = $price * $qty;
      if($check_cart_numbers->rowCount() > 0){
         $message[] = 'already added to cart!';
      }else{

         $insert_cart = $conn->prepare("INSERT INTO `detail_orders`(quantity, sub_total, id_products ) VALUES(?,?,?)");
         $insert_cart->execute([$qty, $sub_total1, $pid ]);
         
         $insert_cart = $conn->prepare("INSERT INTO `cart`(id_users, id_products, name_products, price, quantity, image) VALUES(?,?,?,?,?,?)");
         $insert_cart->execute([$user_id, $pid, $name, $price, $qty, $image]);
         $message[] = 'Berhasil Ditambahkan Keranjang!';

         
      }

   }

}

?>