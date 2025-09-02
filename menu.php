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
   
<!-- header section starts  -->
<?php include 'components/user_header.php'; ?>
<!-- header section ends -->

<div class="heading">
   <h3>Menu</h3>
   <p><a href="home.php">Home</a> <span> / Produk</span></p>
</div>

<section class="category">

   <h1 class="title"></h1>

   <div class="box-container">

      <a href="category.php?category=keripik singkong" class="box">
         <img src="images/singkong.png" alt="">
         <h3>Keripik Singkong</h3>
      </a>

      <a href="category.php?category=keripik pisang" class="box">
         <img src="images/pisang.png" alt="">
         <h3>Keripik Pisang</h3>
      </a>

      <a href="category.php?category=keripik tempe" class="box">
         <img src="images/tempe.png" alt="">
         <h3>Keripik Tempe</h3>
      </a>

      <a href="category.php?category=rempeyek" class="box">
         <img src="images/rempeyek.png" alt="">
         <h3>Rempeyek</h3>
      </a>

   </div>

</section>

<!-- menu section starts  -->

<section class="products">

   <h1 class="title">Produk</h1>

   <div class="box-container">

      <?php
         $select_products = $conn->prepare("SELECT * FROM `products`ORDER BY `products`.`name_products` ASC");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="box">
         
         <input type="hidden" name="id_products" value="<?= $fetch_products['id_products']; ?>">
         <input type="hidden" name="name_products" value="<?= $fetch_products['name_products']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
         <a href="quick_view.php?id_products=<?= $fetch_products['id_products']; ?>" class="fas fa-eye"></a>
         <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
         <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
         <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
         <div class="name"><?= $fetch_products['name_products']; ?></div>
         <div class="flex">
            <div class="price"><span>Rp. </span><?= $fetch_products['price']; ?></div>
            <input type="hidden" name="sub" value="<?= $sub_total = ($fetch_products['price'] * $qty); ?>">
            <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2" required>
         </div>
      </form>
      <?php
            }
         }else{
            echo '<p class="empty">Untuk Sekarang Masih Belum Ada Produk Yang Ditambahkan!</p>';
         }
      ?>

   </div>
   
</section>


<!-- menu section ends -->
























<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->








<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>