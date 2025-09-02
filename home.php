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
   <title>Home</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style1.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>


<div class="heading1">
   <h1></h1>
   <p><a href="home.php"></a> <span> </span></p>



<section class="hero">

   <div class="swiper hero-slider">

      <div class="swiper-wrapper">

         <div class="swiper-slide slide">
            <div class="content">
            
            <h1 data-aos="fade-up">Isi Waktu Gabutmu
            <br>Dengan Cemilku</h1>
               <a href="menu.php" class="btn" color>Lihat Produk</a>
            </div>
            <div class="image">
               <img src="images/produk awal.png" alt="">
            </div>
         </div>

         <div class="swiper-slide slide">
            <div class="content">
               
            <h1 data-aos="fade-up">Cemilku?
            <br>Cemilin Aja</h1>
               <a href="menu.php" class="btn">Lihat Produk</a>
            </div>
            <div class="image">
               <img src="images/produk2.png" alt="">
            </div>
         </div>

         <div class="swiper-slide slide">
            <div class="content">
           
            <h1 data-aos="fade-up">Cemilku Siap
            <br>Menemani Galaumu</h1>
               <a href="menu.php" class="btn">Lihat Produk</a>
            </div>
            <div class="image">
               <img src="images/produk3.png" alt="">
            </div>
         </div>

      </div>

      <div class="swiper-pagination"></div>

   </div>

</section>
</div>





<section class="products">

   <h1 class="title">Produk Terbaru</h1>

   <div class="box-container">

      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` ORDER BY `products`.`id_products` DESC LIMIT 3");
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

   <div class="more-btn">
      <a href="menu.php" class="btn">Lihat Semua</a>
   </div>

</section>


















<?php include 'components/footer.php'; ?>


<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".hero-slider", {
   loop:true,
   grabCursor: true,
   effect: "flip",
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
});

</script>

</body>
</html>