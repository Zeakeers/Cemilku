<?php
include 'components/connect.php';

session_start();

if(isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
   $user_id = '';
};

if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);
   $cpass = sha1($_POST['cpass']);
   $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

   $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ? ");
   $select_user->execute([$email]);
   $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() < 1){
      echo "<script>alert('Woops! Email Belum Terdaftar.')</script>";
   }else{
      if($pass != $cpass){
         echo "<script>alert('Password Tidak Sesuai')</script>";
      }else{
       
         $insert_user = $conn->prepare("update users set password = ? WHERE email = ? ");
         $insert_user->execute([$pass, $email]);
         $row = $select_user->fetch(PDO::FETCH_ASSOC);
         if($select_user->rowCount() > 0){
            header('location:berhasil_reset.php');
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

 <link rel="stylesheet" type="text/css" href="lupa_password.css">

 <title>Lupa password</title>
</head>
<body>
 <div class="container">
  <form action="" method="POST" class="login-email">
            <p class="login-text" style="font-size: 2rem; font-weight: 800;">Reset Password</p>
         
    
   <div class="input-group">
    <input type="email" placeholder="Email" name="email" oninput="this.value = this.value.replace(/\s/g, '')">
   </div>
   <div class="input-group">
    <input type="password" placeholder="Password" name="pass" oninput="this.value = this.value.replace(/\s/g, '')">
    </div>
    <div class="input-group">
    <input type="password" placeholder="Confirm Password" name="cpass" oninput="this.value = this.value.replace(/\s/g, '')">
   </div>
   
      
   
   <div class="input-group">
    <button name="submit" class="btn">Ganti Password</button>
   </div>

   <p class="login-register-text"><a href="login.php">Login </a></p>
  </form>
 </div>
</body>
</html>