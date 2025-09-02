<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
   
}else{
   $user_id = '';
  // header('location:orders.php');
};

// if(isset($_POST['update_status'])){
   
//       $delete_cart_item = $conn->prepare("UPDATE `orders` SET payment_status = selesai WHERE id_orders = ?");
//       $delete_cart_item->execute([$id_orders]);
//       // header('location:cart.php');

   
   
   
// }
if(isset($_POST['update_status'])){
   $orders_id =  $_POST['id_orders'];
   $conn->query("UPDATE `orders` SET payment_status = 'selesai' WHERE id_orders = '$orders_id' ");
   
   
   // header('location:cart.php');
   $message[] = 'Berhasil Merubah status pembelian menjadi selesai';
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>orders</title>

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
   <h3>orders</h3>
   <p><a href="html.php">home</a> <span> / orders</span></p>
</div>

<section class="orders">

   <h1 class="title"></h1>

   <div class="box-container">

   <?php
      if($user_id == ''){
         echo '<p class="empty">Silahkan Login Terlebih dahulu</p>';
      }else{
         // $select_orders = $conn->prepare("SELECT orders.placed_on, orders.nama_user, orders.email, 
         // orders.number, orders.address,orders.method,orders.email, products.name_products, detail_orders.quantity,orders.total_price, 
         // orders.payment_status
         // FROM orders
         // JOIN detail_orders ON detail_orders.id_orders = orders.id_orders
         // JOIN products ON detail_orders.id_products = products.id_products
         // WHERE id_users =?");
         $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE id_users = ?");
         $select_orders->execute([$user_id]);
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
                     $stat = $fetch_orders['id_orders'];
                     $status = $fetch_orders['payment_status'];
   ?>
   <div class="box">
      <p>Tanggal Pemesanan : <span><?= $fetch_orders['placed_on']; ?></span></p>
      <p>Nama : <span><?= $fetch_orders['nama_user']; ?></span></p>
      <p>Email : <span><?= $fetch_orders['email']; ?></span></p>
      <p>Nomor : <span><?= $fetch_orders['number']; ?></span></p>
      <p>Alamat : <span><?= $fetch_orders['address']; ?></span></p>
      <p>Metode Pembayaran : <span><?= $fetch_orders['method']; ?></span></p>
      <p>Produk Yang Dipesan : <span><?= $fetch_orders['total_products']; ?></span></p>
      <!-- <p>Jumlah: <span><?= $fetch_orders['quantity']; ?></span></p> -->
      <p>Total Pembayaran : <span>Rp. <?= $fetch_orders['total_price']; ?>/-</span></p>
      <p> Status : <span style="color:<?php if($fetch_orders['payment_status'] == 'pending'){ echo 'red'; }else{ echo 'green'; }; ?>"><?= $fetch_orders['payment_status']; ?></span> </p>
      <form action="" method="post" class ="aas">
      <input type="hidden" name="id_orders" value="<?= $fetch_orders['id_orders']; ?>">
      <a href="https://wa.me/6285954654282" class="btn <?php if($fetch_orders['payment_status'] == 'diproses'){echo 'disabled';}elseif($fetch_orders['payment_status'] == 'selesai'){echo 'disabled';} ?>" style="justify-content: left;width:50%; background:var(--red); color:var(--white);" name="submit">Batalkan Pesanan</a> 
   <div class="more-btn">
      
      <button type="submit" class="btn <?php if($fetch_orders['payment_status'] == 'pending')
      {echo 'disabled';}elseif($fetch_orders['payment_status'] == 'selesai'){echo 'disabled';} 
      ?>" name="update_status" onclick="return confirm('klik yes jika pesanan telah diterima');">Selesai</button>
     
   </div>
   </form>
      
      
        
   </div>
   <?php
      }
      }else{
         echo '<p class="empty">Anda Belum Memesan!</p>';
      }
      }
   ?>

   </div>

</section>










<!-- footer section starts  -->
<?php include 'components/footer.php'; ?>
<!-- footer section ends -->






<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>