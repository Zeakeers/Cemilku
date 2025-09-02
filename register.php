<?php 

include 'components/connect.php';

session_start();

if(isset($_SESSION['id_user'])){
   $user_id = $_SESSION['id_user'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $name = $_POST['nama_user'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? OR number = ?");
   $select_user->execute([$email, $number]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      echo "<script>alert('Woops! Email atau Nomor Telepon Sudah Terdaftar.')</script>";
   }else{
      if($pass != $cpass){
         echo "<script>alert('Password Tidak Sesuai')</script>";
      }else{
         $insert_user = $conn->prepare("INSERT INTO `users`(nama_user, email, number, password) VALUES(?,?,?,?)");
         $insert_user->execute([$name, $email, $number, $cpass]);
         $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
         $select_user->execute([$email, $pass]);
         $row = $select_user->fetch(PDO::FETCH_ASSOC);
         if($select_user->rowCount() > 0){
            $_SESSION['id_user'] = $row['id_user'];
            header('location:home.php');
         }
      }
   }

}

?>

<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">

 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

 <link rel="stylesheet" type="text/css" href="register.css">

 <title>Register</title>
</head>
<body>
<!-- <section class="gambar">

<div class="row">

   <div class="image">
      <img src="images/register1.png" alt="">
   </div> -->

  

</div>

</section>
 <div class="container">
  <form action="" method="POST" class="login-email">
            <p class="login-text" style="font-size: 2rem; font-weight: 800;">Register</p>
   <div class="input-group">
    <input type="text" placeholder="Username" name="nama_user" required placeholder="Masukan Nama Anda">
   </div>
   <div class="input-group">
    <input type="email" placeholder="Email" name="email" required placeholder="Masukan Email Anda" oninput="this.value = this.value.replace(/\s/g, '')">
   </div>
   <div class="input-group">
    <input type="password" placeholder="Password" name="pass" required placeholder="Masukan Password Anda" oninput="this.value = this.value.replace(/\s/g, '')">
            </div>
            <div class="input-group">
            <input type="password" placeholder="Confirm Password" name="cpass" required placeholder="Konfirmasi Password Anda" oninput="this.value = this.value.replace(/\s/g, '')">
   </div>
   <div class="input-group">
    <input type="number" placeholder="No telepon" name="number" required placeholder="Masukan Nomer Telphone anda" min="0" max="9999999999999" minLength='10' maxlength="13">
   </div>
   <div class="input-group">
    <button name="submit" class="btn">Register</button>
   </div>
   <p class="login-register-text">Anda sudah punya akun? <a href="login.php">Login </a></p>
  </form>
 </div>
</body>
</html>