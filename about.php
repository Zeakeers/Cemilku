<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
}else{
   $user_id = '';
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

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
   <h3>about us</h3>
   <p><a href="home.php">Home</a> <span> / About</span></p>
</div>

<!-- about section starts  -->

<section class="about">

   <div class="row">

      <div class="image">
         <img src="images/about-img1.jpg" alt="">
      </div>

      <div class="content">
         <h3>Tentang Kami</h3>
         <p>Cemilku adalah website yang menjual berbagai macam produk UMKM khususnya di bidang kuliner makanan ringan.
            Kami menyediakan banyak varian untuk para pecinta keripik dan sejenisnya dengan kualitas yang terjamin dan dijamin pasti akan menyenangkan hati anda.</br></br>
            Sudah 5 tahun kami membuat snack atau makanan ringan dan menjualnya kepada konsumen via offline. Oleh karena itu sesuai request dari para pelanggan setia,
             kami telah membuat website Cemilku agar memudahkan pelanggan setia ataupun calon pembeli untuk membeli produk kami.</p>
         <a href="menu.php" class="btn">Menu Kita</a>
      </div>

   </div>

</section>

<!-- about section ends -->

<!-- steps section starts  -->

<section class="steps">

   <h1 class="title">Langkah Lebih Efisien</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/order.png" alt="">
         <h3>Pilih Orderan</h3>
         <p>Pilih Pesanan Sesuai dengan kebutuhan anda</p>
      </div>

      <div class="box">
         <img src="images/delivery.png" alt="">
         <h3>Pengiriman Cepat</h3>
         <p>Pengiriman dijamin Pasti akan Cepat</p>
      </div>

      <div class="box">
         <img src="images/burger.png" alt="">
         <h3>Nikmati Makanan Anda</h3>
         <p>Nikmati makanan yang telah sampai</p>
      </div>

   </div>

</section>

<!-- steps section ends -->

<!-- reviews section starts  -->

<section class="reviews">

   <h1 class="title">Galeri Produk</h1>

   <div class="swiper reviews-slider">

      <div class="swiper-wrapper">

         <div class="swiper-slide slide">
            <img src="images/produk-1.jpg" alt="">
            <p></p>
            
            
         </div>

         <div class="swiper-slide slide">
            <img src="images/produk-2.jpg" alt="">
            <p></p>
            
            
         </div>

         <div class="swiper-slide slide">
            <img src="images/produk-3.jpg" alt="">
            <p></p>
            
            
         </div>

         <div class="swiper-slide slide">
            <img src="images/produk-4.jpg" alt="">
            <p></p>
            
            
         </div>

         <div class="swiper-slide slide">
            <img src="images/produk5.jpg" alt="">
            <p></p>
            
            
         </div>

         <div class="swiper-slide slide">
            <img src="images/produk6.jpg" alt="">
            <p></p>
            
         </div>

      </div>

      <div class="swiper-pagination"></div>

   </div>

</section>

<!-- reviews section ends -->


















<br><br><br><br><br>
<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->=






<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<script>

var swiper = new Swiper(".reviews-slider", {
   loop:true,
   grabCursor: true,
   spaceBetween: 20,
   pagination: {
      el: ".swiper-pagination",
      clickable:true,
   },
   breakpoints: {
      0: {
      slidesPerView: 1,
      },
      700: {
      slidesPerView: 2,
      },
      1024: {
      slidesPerView: 3,
      },
   },
});

</script>

</body>
</html>