<?php

include 'components/connect.php';

// function autoNumber($id, $table){
//    $query = (SELECT MAX(RIGHT('.$id.', 4)) as max_id FROM `orders` ORDER BY  id_orders);
//    $result = mysql_query($query);
//    $data = mysql_fetch_array($result);
//    $id_max = $data['max_id'];
//    $sort_num = (int) substr($id_max, 1, 4);
//    $sort_num++;
//    $new_code = sprintf("%04s", $sort_num);
//    return $new_code;
//   }
session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
   // $id_products = $_SESSION['id_products'];
   // $id_orders = $_SESSION['id_orders'];
}else{
   $user_id = '';
   $id_products = '';
   $id_orders = '';
   header('location:home.php');
};

if(isset($_POST['submit'])){

   $name = $_POST['nama_user'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $method = $_POST['method'];
   $method = filter_var($method, FILTER_SANITIZE_STRING);
   $address = $_POST['address'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);
   $sub = $_POST['sub_total'];
   $sub = filter_var($sub, FILTER_SANITIZE_STRING);
   $qty = $_POST['quantity'];
   $qty = filter_var($qty, FILTER_SANITIZE_STRING);
   $total_products = $_POST['total_products'];
   $total_price = $_POST['total_price'];
   $date = $_POST['placed_on'];
   $date = filter_var('placed_on', FILTER_SANITIZE_STRING);
   


   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE id_users = ?");
   $check_cart->execute([$user_id]);

   if($check_cart->rowCount() > 0){
      // $_SESSION['quantity'] = $row['quantity'];
      // $_SESSION['total_price'] = $row['total_price'];
      // $id_orders = $_SESSION['id_orders'];
      // $_SESSION['id_products'] = $row['id_products'];

      if($address == ''){
         $message[] = 'Masukan Alamt Anda!';
      }else{
         $connn = new mysqli("localhost","root","","wengsite");

         
         
         // Turn autocommit off
         
         $connn->query("INSERT INTO `orders`( nama_user, number, email, address, method, total_price, id_users, total_products ) 
         VALUES( '$name', '$number', '$email', '$address', '$method', '$total_price','$user_id', '$total_products');");

      //   $querymaxid = $connn->query("SELECT MAX(id_orders) from orders");
      //   $resultidbarang = mysqli_fetch_row($querymaxid);
      //   $idorders = $resultidbarang[0];

      //   $querymaxid1 = $connn->query("SELECT id_products from cart where id_users = '$user_id'");
      //   $resultidbarang1 = mysqli_fetch_row($querymaxid1);
      //   $idproducts = $resultidbarang1[0];
      
    
    
      // $select_cart1 = $conn->prepare("SELECT id_products FROM `detail_transaksi` WHERE id_orders = ?");
      // $select_cart1->execute(['']);
      // if($select_cart1->rowCount() < 1){
      //    while($fetch_cart1 = $select_cart1->fetch(PDO::FETCH_ASSOC)){
            $querymaxid = $connn->query("SELECT MAX(id_orders) from orders");
            $resultidbarang = mysqli_fetch_row($querymaxid);
            $idorders = $resultidbarang[0];
            
            $connn->query("UPDATE detail_orders set id_orders = '$idorders' where id_orders IS NULL ");
            // $insert_detail_order = $conn->prepare("INSERT INTO `detail_orders` values(?,?,?,?)");
            // $insert_detail_order ->execute([$qty, $sub, $idproducts, $idorders]);
      //    }
      // }
      // if($select_cart1->rowCount() > 0){
         // $i=0;
         // while($i < $id_orders_count){
         //    $querymaxid = $connn->query("SELECT MAX(id_orders) from orders");
         //    $resultidbarang = mysqli_fetch_row($querymaxid);
         //    $idorders = $resultidbarang[0];
         //    // $querymaxid1 = $connn->query("SELECT id_products from cart where id_users = '$user_id'");
         //    // $resultidbarang1 = mysqli_fetch_row($querymaxid1);
         //    // $idproducts = $resultidbarang1[0];
         //    // $cart_items1[] = $fetch_cart1['id_products'];
         //    // $idproducts = implode($cart_items1);
         //    $connn->query("INSERT INTO detail_orders VALUES('$qty', '$sub', '$idproducts', '$idorders')");
         //    // $insert_detail_order = $conn->prepare("INSERT INTO `detail_orders` values(?,?,?,?)");
         //    // $insert_detail_order ->execute([$qty, $sub, $idproducts, $idorders]);
         // }
      
      // }else{
      //    echo '<p class="empty">user id kosong</p>';
      // }
        $connn->commit();
       
         
         // Commit transaction
      

         // $id_orders = $_GET['id_orders'];
         // $test = $connn->query("SELECT MAX(id_orders) FROM `orders` WHERE id_orders")
         // $insert_order = $conn->prepare("INSERT INTO `orders`(id_users, nama_user, number, Email, Method, address, total_price) VALUES(?,?,?,?,?,?,?)");
         // $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_price]);


         // $insert_detail_order = $conn->prepare("INSERT INTO `detail_orders`(quantity, sub_total, id_products, id_orders) VALUES(?,?,?,?)");
         // $insert_detail_order->execute([$qty, $sub, $id_products, $id_orders]);


         $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE id_users = ?");
         $delete_cart->execute([$user_id]);

         $message[] = 'order placed successfully!';
      }
      
   }else{
      $message[] = 'your cart is empty';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>checkout</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style1.css">

</head>
<body>
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<div class="heading">
   <h3>checkout</h3>
   <p><a href="home.php">home</a> <span> / checkout</span></p>
</div>

<section class="checkout">

   <h1 class="title"></h1>

<form action="" method="post">

   <div class="cart-items">
      <h3>cart items</h3>
      <?php
         $grand_total = 0;
         $cart_items[] = '';
         $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE id_users = ?");
         $select_cart->execute([$user_id]);
         if($select_cart->rowCount() > 0){
            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
               $cart_items[] = '</br>'.$fetch_cart['name_products'].' ('.$fetch_cart['price'].' x '. $fetch_cart['quantity'].') </n> ';
               $quantity = $fetch_cart['quantity'];
               $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
               $total_products = implode($cart_items);
               $grand_total += ($fetch_cart['price'] * $fetch_cart['quantity']);
      ?>
      <p><span class="name_products"><?= $fetch_cart['name_products']; ?></span><span class="price">Rp. <?= $fetch_cart['price']; ?> x <?= $fetch_cart['quantity']; ?></span></p>
      <?php
            }
            
         }else{
            echo '<p class="empty">your cart is empty!</p>';
         }
      ?>
      <p class="grand-total"><span class="name_products">grand total :</span><span class="price">Rp. <?= $grand_total; ?></span></p>
      <a href="cart.php" class="btn">veiw cart</a>
   </div>

   <input type="hidden" name="total_products" value="<?= $total_products; ?>">
   <input type="hidden" name="total_price" value="<?= $grand_total; ?>" value="">
   <input type="hidden" name="nama_user" value="<?= $fetch_profile['nama_user'] ?>">
   <input type="hidden" name="number" value="<?= $fetch_profile['number'] ?>">
   <input type="hidden" name="email" value="<?= $fetch_profile['email'] ?>">
   <input type="hidden" name="address" value="<?= $fetch_profile['address'] ?>">
   <input type="hidden" name="id_products" value="<?= $idproducts ?>">
   <input type="hidden" name="id_order" value="<?= $idorders ?>">
   <input type="hidden" name="sub_total" value="<?= $sub_total ?>">
   <input type="hidden" name="quantity" value="<?= $quantity ?>">
   <input type="hidden" name="placed_on" value="<?= $date ?>">
   

   <div class="user-info">
      <h3>data diri</h3>
      <p><i class="fas fa-user"></i><span><?= $fetch_profile['nama_user'] ?></span></p>
      <p><i class="fas fa-phone"></i><span><?= $fetch_profile['number'] ?></span></p>
      <p><i class="fas fa-envelope"></i><span><?= $fetch_profile['email'] ?></span></p>
      <a href="update_profile.php" class="btn">perbarui data diri</a>
      <h3>alamat pengiriman</h3>
      <p><i class="fas fa-map-marker-alt"></i><span><?php if($fetch_profile['address'] == ''){echo 'please enter your address';}else{echo $fetch_profile['address'];} ?></span></p>
      <a href="update_address.php" class="btn">perbarui data alamat</a>
      <select name="method" class="box" required>
         <option value="" disabled selected>pilih methode pembayaran --</option>
         <option value="cash on delivery">COD (Cash On Delivery)</option>
         <option value="pre order">PO (Pre Order)</option>

      </select>
      <input type="submit" value="Checkout" class="btn <?php if($fetch_profile['address'] == ''){echo 'disabled';} ?>" style="width:50%; background:var(--red); color:var(--white);" name="submit">
   
   </div>

</form>
   
</section>









<!-- footer section starts  -->
<?php include 'components/footer2.php'; ?>
<!-- footer section ends -->






<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>