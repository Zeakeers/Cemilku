<?php

include 'components/connect.php';

session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
}else{
   $user_id = '';
   header('location:home.php');
};

if(isset($_POST['submit'])){

   $address = $_POST['building'].', '.$_POST['area'].', '.$_POST['town'] .', '. $_POST['city'] .' - '. $_POST['pin_code'];
   $address = filter_var($address, FILTER_SANITIZE_STRING);

   $update_address = $conn->prepare("UPDATE `users` set address = ? WHERE id_users = ?");
   $update_address->execute([$address, $user_id]);

   $message[] = 'Alamat Berhasil Disimpan';

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update alamat</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style1.css">

</head>
<body>
   
<?php include 'components/user_header.php' ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Alamatmu</h3>
      <input type="text" class="box" placeholder="Jalan" required maxlength="50" name="building">
      <input type="text" class="box" placeholder="Desa" required maxlength="50" name="area">
      <select class="box" name="town" required>
         <option value="" disabled selected>Kecamatan--</option>
         <option value="Nganjuk">Nganjuk</option>
         <option value="Pace">Pace</option>
         <option value="Loceret">Loceret</option>
         <option value="Sukomoro">Sukomoro</option>
         <option value="Brebek">Brebek</option>
         <option value="Bagor">Bagor</option>
         <option value="Wilangan">Wilangan</option>
         <option value="Baron">Baron</option>
         <option value="Rejoso">Rejoso</option>
         <option value="Gondang">Gondang</option>
         <option value="Jatikalen">Jatikalen</option>
         <option value="lengkong">lengkong</option>
         <option value="Ngetos">Ngetos</option>
         <option value="Ngluyu">Ngluyu</option>
         <option value="Ngronggot">Ngronggot</option>
         <option value="PatianRowo">PatianRowo</option>
         <option value="Sawahan">Sawahan</option>
         <option value="Tanjunganom">Tanjunganom</option>
         <option value="Prambon">Prambon</option>
         <option value="Lengkong">Lengkong</option>

         </select>
      <select  class="box" name="city"required>
         <option value="" disabled selected>Kabupaten/Kota --</option>
         <option value="Nganjuk">Nganjuk</option>
      </select>
      <input type="number" class="box" placeholder="Kode Pos" required max="999999" min="0" maxlength="6" name="pin_code">
      <input type="submit" value="Simpan Alamat" name="submit" class="btn">
   </form>

</section>









<br><br><br><br><br><br>
<?php include 'components/footer2.php' ?>







<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>