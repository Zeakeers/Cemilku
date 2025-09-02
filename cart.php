<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
}else{
   $user_id = '';
   // header('location:home.php');
};

if(isset($_POST['delete'])){
   $cart_id = $_POST['cart_id'];
   $id_products = $_POST['id_products'];
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id_cart = ?");
   $delete_cart_item->execute([$cart_id]);
   $delete_cart_item = $conn->prepare("DELETE FROM `detail_orders` WHERE id_products = ? and id_orders IS NULL");
   $delete_cart_item->execute([$id_products]);
   $message[] = 'barang Berhasil Dihapus!';
}

if(isset($_POST['delete_all'])){
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id_users = ?");
   $delete_cart_item->execute([$user_id]);
   $delete_cart_item = $conn->prepare("DELETE FROM `detail_orders` WHERE id_orders IS NULL");
   $delete_cart_item->execute([]);
   // header('location:cart.php');
   $message[] = 'Berhasil Menghapus Semua Keranjang!';
}

if(isset($_POST['update_qty'])){
   $sub_total1 = $_POST['sub'];
   $id_products = $_POST['id_products'];
   $cart_id = $_POST['cart_id'];
   $qty = $_POST['qty'];
   $qty = filter_var($qty, FILTER_SANITIZE_STRING);
   $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id_cart = ?");
   $update_qty->execute([$qty, $cart_id]);
   $update_qty = $conn->prepare("UPDATE `detail_orders` SET quantity = ?, sub_total = ? WHERE id_products = ? and id_orders IS NULL");
   $update_qty->execute([$qty, $sub_total1, $id_products]);
   $message[] = 'Jumlah barang Berhasil Diupdate';
}

$grand_total = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>cart</title>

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
   <h3>Keranjang Belanja</h3>
   <p><a href="home.php">Home</a> <span> / Keranjang</span></p>
</div>

<!-- shopping cart section starts  -->

<section class="products">

   <h1 class="title"></h1>

   <div class="box-container">

      <?php
         $grand_total = 0;
         $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE id_users = ?");
         $select_cart->execute([$user_id]);
         if($select_cart->rowCount() > 0){
            while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="box">
         <input type="hidden" name="cart_id" value="<?= $fetch_cart['id_cart']; ?>">
         <input type="hidden" name="id_products" value="<?= $fetch_cart['id_products']; ?>">
         <a disabled selected class="fas fa-eye"></a>
         <button type="submit" class="fas fa-times" name="delete" onclick="return confirm('hapus barang ini?');"></button>
         <img src="uploaded_img/<?= $fetch_cart['image']; ?>" alt="">
         <div class="name"><?= $fetch_cart['name_products']; ?></div>
         <div class="flex">
            <input type="hidden" name="sub" value="<?= $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>">
            <div class="price"><span>Rp. </span><?= $fetch_cart['price']; ?></div>
            <input type="number" name="qty" class="qty" min="1" max="99" value="<?= $fetch_cart['quantity']; ?>" maxlength="2" required>
            <button type="submit" class="fas fa-edit" name="update_qty"></button>
         </div>
         <div class="sub-total"> sub total : <span>Rp. <?= $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>/-</span> </div>
      </form>
      <?php
               $grand_total += $sub_total;
            }
         }else{
            echo '<p class="empty">Keranjang Anda Kosong</p>';
         }
      ?>

   </div>

   <div class="cart-total">
      <p>Total : <span>Rp. <?= $grand_total; ?></span></p>
      <a href="checkout.php" class="btn <?= ($grand_total > 1)?'':'disabled'; ?>">Checkout</a>
   </div>

   <div class="more-btn">
      <form action="" method="post" class ="aas">
         <button type="submit" class="delete-btn <?= ($grand_total > 1)?'':'disabled'; ?>" name="delete_all" onclick="return confirm('delete all from cart?');">Hapus Semua</button>
      </form>
      <a href="menu.php" class="btn">Lanjut Belanja</a>
   </div>

</section>

<!-- shopping cart section ends -->









<br><br><br><br><br><br><br><br><br><br><br><br><br>
<!-- footer section starts  -->
<?php include 'components/footer2.php'; ?>
<!-- footer section ends -->








<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>