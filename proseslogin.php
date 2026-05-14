<?php 
include'koneksi.php';
session_start();

if(isset($_POST['login'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];
  if($email == "" || $password == "") {
  header("Location:login.php?pesan=kosong");
} else {
    $data = mysqli_query($konek, "SELECT * FROM user WHERE email='$email' AND password='$password'");
    $cek =mysqli_num_rows($data);
    if($cek > 0) {
       $_SESSION['login'] = true;
       $_SESSION['email'] = $email;
       header("Location:index.php");

    } else {
        header("Location:login.php?pesan=salah");    }

}
}
?>