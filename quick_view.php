<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
}else{
   $user_id = '';
};

include 'components/add_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Produk</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style1.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<section class="quick-view">

   <h1 class="title">Produk</h1>

   <?php
      $pid = $_GET['id_products'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id_products = ?");
      $select_products->execute([$pid]);
      if($select_products->rowCount() > 0){
         while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="" method="post" class="box">
      <input type="hidden" name="id_products" value="<?= $fetch_products['id_products']; ?>">
      <input type="hidden" name="name_products" value="<?= $fetch_products['name_products']; ?>">
      <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
      <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
      <input type="hidden" name="deskripsi" value="<?= $fetch_products['Deskripsi']; ?>">

      <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
      <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
      
      <div class="name"><?= $fetch_products['name_products']; ?> </div>
      <div class="deskripsi"><br>Deskripsi: <br> <?= $fetch_products['Deskripsi']; ?> </div>
      <div class="flex">
         <div class="price"><span>Rp. </span><?= $fetch_products['price']; ?></div>
         <input type="hidden" name="sub" value="<?= $sub_total = ($fetch_cart['price'] * $qty); ?>">
         <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2" required>
      </div>
      <button type="submit" name="add_to_cart" class="cart-btn">Masukan Keranjang</button>
   </form>

   <!-- <form action="" method="post" class="box1">
      
   </form> -->

   
   <?php
         }
      }else{
         echo '<p class="empty">Produk Belum Tersedia!</p>';
      }
   ?>

</section>
















<?php include 'components/footer.php'; ?>


<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>


</body>
</html>