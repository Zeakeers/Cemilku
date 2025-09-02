<?php 
include 'components/connect.php';

session_start();

if(isset($_SESSION['id_users'])){
   $user_id = $_SESSION['id_users'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ?");
   $select_user->execute([$email, $pass]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
      $_SESSION['id_users'] = $row['id_users'];
      $_SESSION['nama_user'] = $row['nama_user'];
      $_SESSION['pass'] = $row['pass'];
      $_SESSION['email'] = $row['email'];
      header('location:berhasil_login.php');
   }else{
      echo "<script>alert('Email atau password Anda salah. Silahkan coba lagi!')</script>";
   }

}

?>



<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">

 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

 <link rel="stylesheet" type="text/css" href="login.css">

 <title>Login</title>
</head>
<body>
 <div class="alert alert-warning" role="alert">
  
 </div>

 <div class="container">
  <form action="login.php" method="POST" class="login-email">
   <p class="login-text" style="font-size: 2rem; font-weight: 800;">Login</p>
   <div class="input-group">
    <input type="email" placeholder="Email" name="email" required placeholder="Masukan Email Anda" oninput="this.value = this.value.replace(/\s/g, '')">
   </div>
   <div class="input-group">
    <input type="password" placeholder="Password" name="pass" required placeholder="Masukan Pasword Anda" oninput="this.value = this.value.replace(/\s/g, '')">
   </div>
   <div class="input-group">
    <button name="submit" class="btn">Login</button>
   </div>
   <p class="login-register-text">Anda belum punya akun? <a href="register.php">Register</a></p>
  
   <p class="login-lupa_password-text"> Anda <a href="reset_password.php">Lupa Password?</a></p>
  </form>
 
 </div>

 
 
</body>
</html>